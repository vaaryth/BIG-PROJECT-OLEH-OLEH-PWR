<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'umkm_partner_id',
        'name',
        'category',
        'umkm_name',
        'origin',
        'price',
        'stock',
        'weight',
        'shelf_life',
        'description',
        'image',
    ];

    public function umkmPartner(): BelongsTo
    {
        return $this->belongsTo(UmkmPartner::class);
    }
}