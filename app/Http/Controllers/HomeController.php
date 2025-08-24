<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\User;
use App\Models\Gallery;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index()
    {
        $programs = Program::active()
                          ->take(3)
                          ->orderBy('created_at', 'desc')
                          ->get();

        $stats = [
            'graduates' => 500,
            'programs' => Program::active()->count(),
            'instructors' => User::instructors()->count(),
            'satisfaction' => 95
        ];

        return view('home.index', compact('programs', 'stats'));
    }

    public function about()
    {
        return view('home.about');
    }

    public function contact()
    {
        return view('home.contact');
    }

    public function galeri()
    {
        // PERBAIKAN: Gunakan kategori yang sama dengan database
        $galleries = Gallery::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('category');

        // PERBAIKAN: Sesuaikan dengan kategori yang ada di database
        $categories = [
            'Seminar' => [
                'title' => 'Kegiatan Seminar',
                'description' => 'Kegiatan Seminar di LPK Sekolahan Indonesia Digital'
            ],
            'Pelatihan' => [
                'title' => 'Kegiatan Pelatihan', 
                'description' => 'Kegiatan Pelatihan di LPK Sekolahan Indonesia Digital'
            ],
            'Kunjungan Industri' => [
                'title' => 'Kunjungan Industri',
                'description' => 'Kunjungan Industri ke Perusahaan'
            ]
        ];

        $gallery_sections = [];

        // Build gallery sections - only include categories that have data
        foreach ($categories as $key => $category) {
            if (isset($galleries[$key]) && $galleries[$key]->count() > 0) {
                $gallery_sections[$key] = [
                    'title' => $category['title'],
                    'description' => $category['description'],
                    'images' => $galleries[$key]->map(function ($gallery) {
                        return [
                            'id' => $gallery->id,
                            'url' => $this->getImageUrl($gallery),
                            'alt' => $gallery->title,
                            'title' => $gallery->title,
                            'description' => $gallery->description ?? ''
                        ];
                    })->toArray()
                ];
            }
        }

        // DEBUGGING: Log untuk melihat data
        \Log::info('Gallery Sections:', $gallery_sections);
        \Log::info('Raw Galleries:', $galleries->toArray());

        return view('home.galeri', compact('gallery_sections'));
    }

    /**
     * PERBAIKAN: Helper method untuk menangani URL gambar
     */
    private function getImageUrl($gallery)
    {
        $imageUrl = $gallery->image_url;
        
        // Jika kosong, return placeholder
        if (empty($imageUrl)) {
            return asset('images/placeholder.jpg');
        }

        // Jika sudah URL lengkap, return langsung
        if (filter_var($imageUrl, FILTER_VALIDATE_URL)) {
            return $imageUrl;
        }

        // PERBAIKAN: Handle path Windows (D:\path\to\file)
        if (preg_match('/^[A-Z]:[\\\\\/]/', $imageUrl)) {
            // Ambil nama file saja
            $filename = basename($imageUrl);
            
            // Cek beberapa kemungkinan lokasi
            $possiblePaths = [
                'images/galeri/' . $filename,
                'storage/images/galeri/' . $filename,
                'storage/gallery/' . $filename,
                'uploads/gallery/' . $filename
            ];
            
            foreach ($possiblePaths as $path) {
                if (file_exists(public_path($path))) {
                    return asset($path);
                }
            }
            
            // Jika tidak ditemukan, log dan return placeholder
            \Log::warning("Gallery image not found: {$filename}");
            return asset('images/placeholder.jpg');
        }

        // Jika path relatif biasa
        if (file_exists(public_path($imageUrl))) {
            return asset($imageUrl);
        }

        // Coba dengan prefix storage/
        $storagePath = 'storage/' . ltrim($imageUrl, '/');
        if (file_exists(public_path($storagePath))) {
            return asset($storagePath);
        }

        // Fallback ke placeholder
        \Log::warning("Gallery image not found: {$imageUrl}");
        return asset('images/placeholder.jpg');
    }

    /**
     * AJAX endpoint untuk mengambil data galeri
     */
    public function galleryData(Request $request)
    {
        $category = $request->get('category');
        
        $query = Gallery::where('is_active', true)->orderBy('created_at', 'desc');
        
        if ($category) {
            $query->where('category', $category);
        }
        
        $galleries = $query->get();
        
        return response()->json([
            'success' => true,
            'data' => $galleries->map(function ($gallery) {
                return [
                    'id' => $gallery->id,
                    'url' => $this->getImageUrl($gallery),
                    'alt' => $gallery->title,
                    'title' => $gallery->title,
                    'description' => $gallery->description ?? '',
                    'category' => $gallery->category
                ];
            })
        ]);
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255', 
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000'
        ]);

        return redirect()->back()->with('success', 'Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.');
    }
}