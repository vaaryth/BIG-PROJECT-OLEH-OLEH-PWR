<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UmkmPartner extends Model
{
    use HasFactory;

    // Menentukan kolom yang boleh di isi
    protected $fillable = [
        'business_name',
        'owner_name',
        'origin_district',
        'phone',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}