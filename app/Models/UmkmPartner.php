<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UmkmPartner extends Model
{
    protected $table = 'umkm_partners';

    protected $fillable = [
        'business_name',
        'owner_name',
        'origin_district',
        'category',
        'phone',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}