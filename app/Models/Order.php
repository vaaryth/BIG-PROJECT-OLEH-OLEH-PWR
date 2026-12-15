<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'order_date',
        'user_email',
        'customer_name',
        'customer_phone',
        'city',
        'shipping_address',
        'items_summary',
        'shipping_method',
        'payment_method',
        'account_number',
        'subtotal',
        'shipping_cost',
        'total_amount',
        'status',
    ];
}