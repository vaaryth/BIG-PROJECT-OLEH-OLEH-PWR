<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
    ['email' => 'admin@purworejo-oleh2.test'],
    [
        'name' => 'Admin Toko Purworejo',
        'password' => Hash::make('admin123'),
    ]
);

        $camilan = Category::firstOrCreate(
            ['slug' => 'camilan-gurih-gorengan'],
            ['name' => 'Camilan Gurih & Gorengan', 'description' => 'Camilan khas Purworejo']
        );

        $jajanan = Category::firstOrCreate(
            ['slug' => 'jajanan-tradisional-manis'],
            ['name' => 'Jajanan Tradisional & Manis', 'description' => 'Kue tradisional dan camilan manis']
        );

        $geblek = Product::firstOrCreate(
            ['name' => 'Geblek Renteng Purworejo'],
            [
                'category_id' => $camilan->id,
                'origin_area' => 'Purworejo Kota',
                'weight_gram' => 500,
                'price' => 15000,
                'stock' => 40,
                'description' => 'Camilan aci gurih khas Purworejo.',
            ]
        );

        $clorot = Product::firstOrCreate(
            ['name' => 'Clorot Daun Kelapa'],
            [
                'category_id' => $jajanan->id,
                'origin_area' => 'Kutoarjo, Purworejo',
                'weight_gram' => 300,
                'price' => 18000,
                'stock' => 35,
                'description' => 'Jajanan tradisional manis khas Purworejo.',
            ]
        );

        $customer = Customer::firstOrCreate(
            ['email' => 'pembeli@purworejo-oleh2.test'],
            [
                'full_name' => 'Farid Pembeli',
                'whatsapp_number' => '081234567890',
                'shipping_address' => 'Jl. Jenderal Sudirman No. 10',
                'city' => 'Purworejo',
            ]
        );

        Order::firstOrCreate(
            ['order_code' => 'PWR-SEED-001'],
            [
                'customer_id' => $customer->id,
                'product_id' => $geblek->id,
                'quantity' => 2,
                'total_price' => 30000,
                'status' => 'diproses',
                'notes' => 'Pesanan awal seeder',
            ]
        );
    }
}