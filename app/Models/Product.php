<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara mass assignment
     */
    protected $fillable = [
        'category_id',
        'nama_produk',
        'warna',
        'ukuran',
        'harga',
        'foto',
        'deskripsi',
    ];

    /**
     * Casting tipe data otomatis
     */
    protected $casts = [
        'harga' => 'decimal:2',
    ];

    /**
     * Relasi ke model Category
     * Satu produk milik satu kategori
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Accessor: Ambil URL foto lengkap (storage/public)
     */
    public function getFotoUrlAttribute()
    {
        return $this->foto 
            ? Storage::url($this->foto) 
            : asset('images/no-image.png');
    }

    /**
     * Scope untuk pencarian produk
     */
    public function scopeSearch($query, $keyword)
    {
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_produk', 'like', "%{$keyword}%")
                  ->orWhere('warna', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }
        return $query;
    }

    /**
     * Scope untuk filter berdasarkan kategori
     */
    public function scopeFilterCategory($query, $categoryId)
    {
        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }
        return $query;
    }
}
