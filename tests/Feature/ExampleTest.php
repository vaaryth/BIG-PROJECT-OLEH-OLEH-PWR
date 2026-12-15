<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_storefront_can_be_viewed_without_login_but_buying_requires_customer_login(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('PurwoRasa Marketplace')
            ->assertSee('Lanting Bawang & Ketumbar Kutoarjo')
            ->assertSee('Login untuk membeli')
            ->assertDontSee('Tambah ke Keranjang');
    }

    public function test_storefront_search_filters_products_on_the_server(): void
    {
        $this->get('/?q=Lanting')
            ->assertOk()
            ->assertSee('Lanting Bawang & Ketumbar Kutoarjo')
            ->assertDontSee('Clorot Janur Gula Aren Asli');
    }

    public function test_products_api_route_is_not_registered(): void
    {
        $this->get('/api/products')->assertNotFound();
    }

    public function test_guest_is_redirected_to_login_when_opening_cart_or_checkout(): void
    {
        $this->get('/keranjang')->assertRedirect('/login');
        $this->get('/checkout')->assertRedirect('/login');
        $this->post('/checkout')->assertRedirect('/login');
    }

    public function test_logged_in_customer_can_open_cart_and_checkout(): void
    {
        $customer = User::where('email', 'nadia@purworasa.id')->firstOrFail();

        $this->actingAs($customer)
            ->get('/keranjang')
            ->assertOk()
            ->assertSee('Keranjang Belanja');

        $this->actingAs($customer)
            ->get('/checkout')
            ->assertOk()
            ->assertSee('Checkout & Pembayaran');
    }

    public function test_logged_in_customer_can_submit_an_order_and_stock_is_reduced(): void
    {
        $customer = User::where('email', 'nadia@purworasa.id')->firstOrFail();
        $product = Product::where('name', 'Lanting Bawang & Ketumbar Kutoarjo')->firstOrFail();
        $initialStock = $product->stock;

        $this->actingAs($customer)
            ->post('/checkout', [
                'full_name' => 'Nadia Kusumawardhani',
                'whatsapp_number' => '0812-9981-2231',
                'city' => 'Jakarta Selatan',
                'shipping_address' => 'Jl. Contoh No. 1',
                'shipping_method' => 'JNE Reguler',
                'payment_method' => 'COD',
                'direct_order' => 0,
                'items' => [
                    ['id' => $product->id, 'qty' => 2],
                ],
            ])
            ->assertRedirect('/pesanan-saya')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('orders', [
            'user_email' => $customer->email,
            'customer_name' => 'Nadia Kusumawardhani',
            'items_summary' => '2× Lanting Bawang & Ketumbar Kutoarjo',
        ]);
        $this->assertSame($initialStock - 2, $product->fresh()->stock);
    }

    public function test_admin_cannot_use_customer_cart_checkout_or_order_history(): void
    {
        $admin = User::where('email', 'admin@purworasa.id')->firstOrFail();

        $this->actingAs($admin)->get('/keranjang')->assertForbidden();
        $this->actingAs($admin)->get('/checkout')->assertForbidden();
        $this->actingAs($admin)->get('/pesanan-saya')->assertForbidden();
    }

    public function test_login_requires_the_selected_account_type_to_match(): void
    {
        $this->post('/login', [
            'role' => 'admin',
            'email' => 'nadia@purworasa.id',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'role' => 'customer',
            'email' => 'nadia@purworasa.id',
            'password' => 'password',
        ])->assertRedirect('/');
    }

    public function test_admin_is_redirected_to_management_area_instead_of_storefront(): void
    {
        $admin = User::where('email', 'admin@purworasa.id')->firstOrFail();

        $this->actingAs($admin)
            ->get('/')
            ->assertRedirect('/admin/products');
    }

    public function test_admin_crud_requires_login(): void
    {
        $this->get('/admin/products')->assertRedirect('/login');
    }
}
