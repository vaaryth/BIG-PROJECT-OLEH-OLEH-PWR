<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migrasi untuk membuat tabel `orders` pada database PurwoRasa.
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel pesanan beserta snapshot penerima dan rincian biaya.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();          // Kode unik invoice/pesanan
            $table->string('order_date');                      // Tanggal transaksi diformat teks
            $table->string('user_email')->nullable();          // Email akun pembeli untuk riwayat pesanan
            $table->string('customer_name');                   // Snapshot nama penerima
            $table->string('customer_phone');                  // Snapshot nomor WhatsApp penerima
            $table->string('city');                            // Kota/kabupaten tujuan pengiriman
            $table->text('shipping_address');                  // Alamat lengkap pengiriman
            $table->text('items_summary');                   // Ringkasan produk dan jumlah yang dibeli
            $table->string('shipping_method');                 // Metode pengiriman yang dipilih
            $table->string('payment_method');                  // Metode pembayaran (Transfer Bank / COD)
            $table->string('account_number')->nullable();      // Nomor rekening tujuan jika Transfer Bank
            $table->unsignedInteger('subtotal')->default(0);   // Total harga barang sebelum ongkir
            $table->unsignedInteger('shipping_cost')->default(0); // Biaya pengiriman
            $table->unsignedInteger('total_amount')->default(0);  // Total akhir tagihan (subtotal + ongkir)
            $table->string('status')->default('pending');      // Status pesanan (pending, diproses, dikirim, selesai)
            $table->timestamps();                              // Kolom created_at dan updated_at
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel `orders`.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};