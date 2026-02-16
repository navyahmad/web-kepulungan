<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'umkm_id',
        'name',
        'price',
        'image',
        'description',
    ];

    /**
     * Relasi ke Umkm (satu Product milik satu Umkm)
     */
    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class);
    }
}
