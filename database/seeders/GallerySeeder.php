<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'title' => 'Seminar AI 2025',
                'description' => 'Seminar tentang perkembangan Artificial Intelligence',
                'image_url' => 'D:\LPK--KP-Sekolah.id\images\galeri\Capture.PNG',
                'category' => 'Seminar',
                'is_active' => 1,
            ],
            [
                'title' => 'Pelatihan Web Development',
                'description' => 'Pelatihan dasar pembuatan website dengan Laravel',
                'image_url' => 'D:\LPK--KP-Sekolah.id\images\galeri\Capture.PNG',
                'category' => 'Pelatihan',
                'is_active' => 1,
            ],
            [
                'title' => 'Kunjungan ke PT Industri Kreatif',
                'description' => 'Peserta berkunjung ke perusahaan mitra industri',
                'image_url' => 'D:\LPK--KP-Sekolah.id\images\galeri\Capture.PNG',
                'category' => 'Kunjungan Industri',
                'is_active' => 1,
            ],
        ];

        foreach ($data as $item) {
            Gallery::create($item);
        }
    }
}
