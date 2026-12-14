<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'umkm_partner_id',
        'name',
        'origin_area',
        'weight_gram',
        'price',
        'stock',
        'description',
    ];

    public function umkmPartner(): BelongsTo
    {
        return $this->belongsTo(UmkmPartner::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}