<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Umkm extends Model
{
    protected $fillable = [
        'owner_name',
        'umkm_name',
        'whatsapp',
        'description',
    ];

    /**
     * Relasi ke Product (satu UMKM punya banyak Product)
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
