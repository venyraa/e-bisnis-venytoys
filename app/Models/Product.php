<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'nama_produk',
        'slug',
        'deskripsi',
        'harga',
        'ukuran',
        'gambar',
        'kategori_id',
        'status',
        'is_featured',
    ];

    protected $casts = [
        'status' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function bahans()
    {
        return $this->belongsToMany(Bahan::class, 'bahan_product');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            $product->slug = Str::slug($product->nama_produk);
        });

        static::updating(function ($product) {
            $product->slug = Str::slug($product->nama_produk);
        });
    }
}
