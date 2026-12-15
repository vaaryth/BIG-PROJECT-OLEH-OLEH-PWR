<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\UmkmPartner;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin & User Pembeli (Autentikasi Kelompok)
        User::updateOrCreate(
            ['email' => 'admin@purworasa.id'],
            [
                'name' => 'Admin PurwoRasa',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'nadia@purworasa.id'],
            [
                'name' => 'Nadia Kusumawardhani',
                'password' => Hash::make('beli123'),
                'role' => 'customer',
            ]
        );

        // Mitra UMKM Purworejo
        $umkmList = [
            ['business_name' => 'Sentra Lanting Bu Parti Kutoarjo', 'owner_name' => 'Suparti', 'origin_district' => 'Kec. Kutoarjo', 'category' => 'Camilan Gurih', 'phone' => '0812-3490-1122'],
            ['business_name' => 'Dapur Geblek & Clorot Mbah Kromo', 'owner_name' => 'Sutrisno', 'origin_district' => 'Kec. Grabag', 'category' => 'Jajanan Tradisional', 'phone' => '0857-8812-4409'],
            ['business_name' => 'Kue Satu & Bagelen Baledono', 'owner_name' => 'Sri Wahyuni', 'origin_district' => 'Kec. Purworejo', 'category' => 'Jajanan Tradisional', 'phone' => '0813-5521-9087'],
            ['business_name' => 'Tani Nira Gula Semut Bruno', 'owner_name' => 'Ahmad Fauzi', 'origin_district' => 'Kec. Bruno', 'category' => 'Gula & Minuman', 'phone' => '0821-4099-3310'],
            ['business_name' => 'Dawet Ireng Jembatan Butuh', 'owner_name' => 'Slamet Riyadi', 'origin_district' => 'Kec. Butuh', 'category' => 'Gula & Minuman', 'phone' => '0852-9100-4412'],
            ['business_name' => 'Dapur Krasikan & Jenang Kaligesing', 'owner_name' => 'Endang Lestari', 'origin_district' => 'Kec. Kaligesing', 'category' => 'Jajanan Tradisional', 'phone' => '0819-3320-8871'],
            ['business_name' => 'Sentra Rengginang & Emping Loano', 'owner_name' => 'Hendra Wijaya', 'origin_district' => 'Kec. Loano', 'category' => 'Camilan Gurih', 'phone' => '0878-4410-2290'],
        ];

        $createdUmkm = [];
        foreach ($umkmList as $u) {
            $createdUmkm[] = UmkmPartner::create($u);
        }

        // Produk Khas Purworejo
        $products = [
            [
                'umkm_partner_id' => $createdUmkm[0]->id,
                'name' => 'Lanting Bawang & Ketumbar Kutoarjo',
                'category' => 'Camilan Gurih',
                'umkm_name' => 'Sentra Lanting Bu Parti Kutoarjo',
                'origin' => 'Kec. Kutoarjo',
                'price' => 16500,
                'stock' => 28,
                'weight' => 250,
                'shelf_life' => 45,
                'description' => 'Lanting singkong renyah khas Kutoarjo berbentuk angka delapan dengan bumbu bawang putih ulek dan ketumbar sangrai.',
                'image' => '/images/lanting.jpeg',
            ],
            [
                'umkm_partner_id' => $createdUmkm[1]->id,
                'name' => 'Geblek Renteng Singkong Vakum',
                'category' => 'Camilan Gurih',
                'umkm_name' => 'Dapur Geblek & Clorot Mbah Kromo',
                'origin' => 'Kec. Grabag',
                'price' => 19000,
                'stock' => 15,
                'weight' => 300,
                'shelf_life' => 14,
                'description' => 'Camilan ikonik Purworejo dari pati singkong basah dan bumbu bawang dalam kemasan vakum siap goreng.',
                'image' => '/images/geblek.jpeg',
            ],
            [
                'umkm_partner_id' => $createdUmkm[1]->id,
                'name' => 'Clorot Janur Gula Aren Asli (Isi 10)',
                'category' => 'Jajanan Tradisional',
                'umkm_name' => 'Dapur Geblek & Clorot Mbah Kromo',
                'origin' => 'Kec. Grabag',
                'price' => 24000,
                'stock' => 14,
                'weight' => 400,
                'shelf_life' => 4,
                'description' => 'Kue tradisional kenyal manis dari tepung beras dan gula aren dalam selongsong janur kelapa muda melingkar.',
                'image' => '/images/clorot.jpeg',
            ],
            [
                'umkm_partner_id' => $createdUmkm[2]->id,
                'name' => 'Kue Lompong Ketan Hitam & Kacang (Isi 10)',
                'category' => 'Jajanan Tradisional',
                'umkm_name' => 'Kue Satu & Bagelen Baledono',
                'origin' => 'Kec. Purworejo',
                'price' => 26000,
                'stock' => 18,
                'weight' => 350,
                'shelf_life' => 7,
                'description' => 'Kue basah khas Purworejo berbahan tepung ketan hitam dengan isian kacang tanah tumbuk manis berbungkus daun pisang kering.',
                'image' => '/images/kue_lompong.jpeg',
            ],
            [
                'umkm_partner_id' => $createdUmkm[4]->id,
                'name' => 'Dawet Ireng Jembut Kecabut (Paket 5 Porsi)',
                'category' => 'Gula & Minuman',
                'umkm_name' => 'Dawet Ireng Jembatan Butuh',
                'origin' => 'Kec. Butuh',
                'price' => 32000,
                'stock' => 12,
                'weight' => 650,
                'shelf_life' => 3,
                'description' => 'Paket lengkap cendol hitam abu merang, juruh gula aren kental, dan santan terpisah khas Jembatan Butuh Purworejo.',
                'image' => '/images/dawet_ireng.jpeg',
            ],
            [
                'umkm_partner_id' => $createdUmkm[3]->id,
                'name' => 'Gula Semut Kelapa Organik Bruno',
                'category' => 'Gula & Minuman',
                'umkm_name' => 'Tani Nira Gula Semut Bruno',
                'origin' => 'Kec. Bruno',
                'price' => 27500,
                'stock' => 32,
                'weight' => 250,
                'shelf_life' => 180,
                'description' => 'Gula kelapa kristal murni hasil sadapan nira pegunungan Menoreh Kecamatan Bruno.',
                'image' => '/images/gula_semut.jpeg',
            ],
            [
                'umkm_partner_id' => $createdUmkm[2]->id,
                'name' => 'Roti Bagelen Kering Mentega Baledono',
                'category' => 'Jajanan Tradisional',
                'umkm_name' => 'Kue Satu & Bagelen Baledono',
                'origin' => 'Kec. Purworejo',
                'price' => 22500,
                'stock' => 25,
                'weight' => 220,
                'shelf_life' => 45,
                'description' => 'Roti manis panggang kering oles krim mentega dan gula pasir halus yang renyah khas Baledono Purworejo.',
                'image' => '/images/roti_bagelen.jpeg',
            ],
            [
                'umkm_partner_id' => $createdUmkm[2]->id,
                'name' => 'Kue Satu Kacang Hijau Sangrai',
                'category' => 'Jajanan Tradisional',
                'umkm_name' => 'Kue Satu & Bagelen Baledono',
                'origin' => 'Kec. Purworejo',
                'price' => 18500,
                'stock' => 20,
                'weight' => 200,
                'shelf_life' => 40,
                'description' => 'Kue kering tradisional dari kacang hijau sangrai halus dan gula putih yang lumer di mulut saat disantap.',
                'image' => '/images/kue_satu.jpeg',
            ],
            [
                'umkm_partner_id' => $createdUmkm[5]->id,
                'name' => 'Jenang Krasikan Ketan Gula Merah',
                'category' => 'Jajanan Tradisional',
                'umkm_name' => 'Dapur Krasikan & Jenang Kaligesing',
                'origin' => 'Kec. Kaligesing',
                'price' => 25000,
                'stock' => 16,
                'weight' => 300,
                'shelf_life' => 21,
                'description' => 'Olahan beras ketan sangrai kasar yang dimasak bersama santan kelapa tua dan gula merah asli perbukitan Kaligesing.',
                'image' => '/images/jenang_krasikan.jpeg',
            ],
            [
                'umkm_partner_id' => $createdUmkm[6]->id,
                'name' => 'Rengginang Ketan Terasi & Bawang Loano',
                'category' => 'Camilan Gurih',
                'umkm_name' => 'Sentra Rengginang & Emping Loano',
                'origin' => 'Kec. Loano',
                'price' => 21000,
                'stock' => 24,
                'weight' => 350,
                'shelf_life' => 60,
                'description' => 'Rengginang beras ketan pilihan yang dijemur alami dan siap goreng mekar renyah dengan aroma terasi udang gurih.',
                'image' => '/images/rengginang.jpeg',
            ],
            [
                'umkm_partner_id' => $createdUmkm[6]->id,
                'name' => 'Emping Melinjo Tipis Renyah Bagelen',
                'category' => 'Camilan Gurih',
                'umkm_name' => 'Sentra Rengginang & Emping Loano',
                'origin' => 'Kec. Bagelen',
                'price' => 29000,
                'stock' => 19,
                'weight' => 250,
                'shelf_life' => 60,
                'description' => 'Emping melinjo pipih tipis produksi pengrajin Kecamatan Bagelen dengan rasa gurih alami tanpa pengawet.',
                'image' => '/images/emping.jpeg',
            ],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }

        // Pelanggan awal
        Customer::create([
            'full_name' => 'Nadia Kusumawardhani',
            'email' => 'nadia@purworasa.id',
            'whatsapp_number' => '0812-9981-2231',
            'city' => 'Jakarta Selatan',
            'shipping_address' => 'Jl. Wijaya II No. 45, Kebayoran Baru',
        ]);

        Customer::create([
            'full_name' => 'Bagus Setiawan',
            'email' => 'bagus@purworasa.id',
            'whatsapp_number' => '0822-3109-7745',
            'city' => 'Yogyakarta',
            'shipping_address' => 'Jl. Kaliurang Km 5, Sleman',
        ]);

        // Pesanan awal
        Order::create([
            'order_code' => 'INV-PWR26-001',
            'order_date' => '08 Des 2026',
            'user_email' => 'nadia@purworasa.id',
            'customer_name' => 'Nadia Kusumawardhani',
            'customer_phone' => '0812-9981-2231',
            'city' => 'Jakarta Selatan',
            'shipping_address' => 'Jl. Wijaya II No. 45, Kebayoran Baru',
            'items_summary' => '2× Lanting Bawang & Ketumbar Kutoarjo',
            'shipping_method' => 'JNE Reguler',
            'payment_method' => 'Transfer Bank',
            'account_number' => 'BCA 037-491-8820',
            'subtotal' => 33000,
            'shipping_cost' => 18000,
            'total_amount' => 51000,
            'status' => 'diproses',
        ]);
    }
}