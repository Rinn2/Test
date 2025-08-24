<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image_url',
        'category',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    /** ---------------------------
     * Scope query builder
     * --------------------------- */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    /** ---------------------------
     * Accessor image_url - PERBAIKAN
     * --------------------------- */
    public function getImageUrlAttribute($value)
    {
        if (!$value) {
            return asset('images/placeholder.jpg'); // fallback image
        }

        // Jika URL lengkap (http/https) → langsung return
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        // PERBAIKAN: Handle path Windows dengan lebih baik
        if (preg_match('/^[A-Z]:[\\\\\/]/', $value)) {
            $filename = basename($value);
            // Pastikan file ada di public/images/galeri/
            $fullPath = public_path('images/galeri/' . $filename);
            if (file_exists($fullPath)) {
                return asset('images/galeri/' . $filename);
            } else {
                // Log error untuk debugging
                \Log::warning("Gallery image not found: " . $fullPath);
                return asset('images/placeholder.jpg');
            }
        }

        // Jika relatif (misalnya images/galeri/xxx.png) → langsung asset()
        return asset(ltrim($value, '/'));
    }

    /** ---------------------------
     * Kategori - PERBAIKAN: Sesuaikan dengan data database
     * --------------------------- */
    public static function getCategories()
    {
        return [
            'Seminar' => 'Kegiatan Seminar di LPK Sekolahan Indonesia Digital',
            'Pelatihan' => 'Kegiatan Pelatihan di LPK Sekolahan Indonesia Digital', 
            'Kunjungan Industri' => 'Kunjungan Industri ke Perusahaan'
        ];
    }

    public static function getCategoriesForSelect()
    {
        return collect(self::getCategories())->map(function ($value, $key) {
            return ['value' => $key, 'label' => $value];
        })->values()->toArray();
    }

    public function getCategoryNameAttribute()
    {
        $categories = self::getCategories();
        return $categories[$this->category] ?? $this->category;
    }
}