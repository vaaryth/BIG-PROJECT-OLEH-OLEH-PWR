<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Eloquent untuk merepresentasikan data pesanan (order) pada PurwoRasa.
 */
class Order extends Model
{
    use HasFactory;

    /**
     * Atribut yang diizinkan untuk mass assignment saat membuat atau memperbarui pesanan.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_code',        // Kode unik invoice/pesanan
        'order_date',        // Tanggal transaksi diformat teks
        'user_email',        // Email akun pembeli (untuk riwayat pesanan)
        'customer_name',     // Snapshot nama penerima
        'customer_phone',    // Snapshot nomor WhatsApp penerima
        'city',              // Kota/kabupaten tujuan pengiriman
        'shipping_address',  // Alamat lengkap pengiriman
        'items_summary',     // Ringkasan item dan kuantitas yang dibeli
        'shipping_method',   // Metode pengiriman yang dipilih
        'payment_method',    // Metode pembayaran (Transfer Bank / COD)
        'account_number',    // Nomor rekening tujuan (jika Transfer Bank)
        'subtotal',          // Total harga barang sebelum ongkir
        'shipping_cost',     // Biaya pengiriman
        'total_amount',      // Total akhir tagihan (subtotal + ongkir)
        'status',            // Status pesanan (pending, diproses, dikirim, selesai)
    ];
}