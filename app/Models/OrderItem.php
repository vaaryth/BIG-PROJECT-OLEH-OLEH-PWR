<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Eloquent untuk merepresentasikan rincian item produk pada sebuah pesanan (order).
 */
class OrderItem extends Model
{
    /**
     * Atribut yang diizinkan untuk mass assignment saat mencatat detail item pesanan.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_id',   // ID pesanan induk (foreign key ke tabel orders)
        'product_id', // ID produk yang dibeli (foreign key ke tabel products)
        'quantity',   // Jumlah unit produk
        'unit_price', // Harga satuan produk saat transaksi terjadi
        'subtotal',   // Total harga baris (quantity * unit_price)
    ];

    /**
     * Relasi many-to-one ke pesanan induk.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relasi many-to-one ke data produk terkait.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}