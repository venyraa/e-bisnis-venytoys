<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    protected $fillable = [
        'nama_bahan',
        'deskripsi',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'bahan_product');
    }
}
