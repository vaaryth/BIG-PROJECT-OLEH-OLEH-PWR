<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Update existing product records so their image column points to local files.
     */
    public function up(): void
    {
        $images = [
            'Lanting Bawang & Ketumbar Kutoarjo' => '/images/lanting.jpeg',
            'Geblek Renteng Singkong Vakum' => '/images/geblek.jpeg',
            'Clorot Janur Gula Aren Asli (Isi 10)' => '/images/clorot.jpeg',
            'Kue Lompong Ketan Hitam & Kacang (Isi 10)' => '/images/kue_lompong.jpeg',
            'Dawet Ireng Jembut Kecabut (Paket 5 Porsi)' => '/images/dawet_ireng.jpeg',
            'Gula Semut Kelapa Organik Bruno' => '/images/gula_semut.jpeg',
            'Roti Bagelen Kering Mentega Baledono' => '/images/roti_bagelen.jpeg',
            'Kue Satu Kacang Hijau Sangrai' => '/images/kue_satu.jpeg',
            'Jenang Krasikan Ketan Gula Merah' => '/images/jenang_krasikan.jpeg',
            'Rengginang Ketan Terasi & Bawang Loano' => '/images/rengginang.jpeg',
            'Emping Melinjo Tipis Renyah Bagelen' => '/images/emping.jpeg',
        ];

        foreach ($images as $productName => $imagePath) {
            DB::table('products')
                ->where('name', $productName)
                ->update([
                    'image' => $imagePath,
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Keep rollback image references local as well.
     */
    public function down(): void
    {
        $productNames = [
            'Lanting Bawang & Ketumbar Kutoarjo',
            'Geblek Renteng Singkong Vakum',
            'Clorot Janur Gula Aren Asli (Isi 10)',
            'Kue Lompong Ketan Hitam & Kacang (Isi 10)',
            'Dawet Ireng (Paket 5 Porsi)',
            'Gula Semut Kelapa Organik Bruno',
            'Roti Bagelen Kering Mentega Baledono',
            'Kue Satu Kacang Hijau Sangrai',
            'Jenang Krasikan Ketan Gula Merah',
            'Rengginang Ketan Terasi & Bawang Loano',
            'Emping Melinjo Tipis Renyah Bagelen',
        ];

        DB::table('products')
            ->whereIn('name', $productNames)
            ->update([
                'image' => '/images/no-image.svg',
                'updated_at' => now(),
            ]);
    }
};
