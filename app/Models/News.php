<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'image',
        'excerpt',
        'content',
        'published_at',
        'updated_by',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function updatedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }

    /**
     * URL gambar lewat route Laravel (stream dari disk default).
     * ?v= membuat cache browser ikut ter-refresh saat gambar diganti.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null; // Atau fallback jika ada
        }

        // Jika image sudah berupa URL penuh (misal dari seeder lama)
        if (\Illuminate\Support\Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return route('news.image', $this) . '?v=' . $this->updated_at?->timestamp;
    }

    /**
     * Jembatan agar View yang memanggil $news->imageUrl() tidak error.
     * Method ini otomatis mengambil nilai dari accessor getImageUrlAttribute().
     */
    public function imageUrl(): ?string
    {
        return $this->image_url;
    }
}