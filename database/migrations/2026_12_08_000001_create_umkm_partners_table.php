<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Membuat tabel umkm_partners
        Schema::create('umkm_partners', function (Blueprint $table) {
            $table->id();
            $table->string('business_name');
            $table->string('owner_name');
            $table->string('origin_district');
            $table->string('phone');
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    // menghapus tabel umkm_partners
    public function down(): void
    {
        Schema::dropIfExists('umkm_partners');
    }
};