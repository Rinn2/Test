<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage; // Pastikan facade Storage di-import

class GalleryController extends Controller
{
    /**
     * Menampilkan data untuk halaman galeri publik.
     */
    public function index()
    {
        // Ambil galeri yang aktif dan kelompokkan berdasarkan kategori
        $galleries = Gallery::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('category');

        // Definisi kategori untuk judul dan deskripsi section
        $categories = [
            'Seminar' => [
                'title' => 'Kegiatan Seminar',
                'description' => 'Dokumentasi kegiatan seminar yang diadakan'
            ],
            'Pelatihan' => [
                'title' => 'Kegiatan Pelatihan',
                'description' => 'Aktivitas pelatihan peserta dalam berbagai bidang'
            ],
            'Kunjungan Industri' => [
                'title' => 'Kunjungan Industri',
                'description' => 'Dokumentasi kegiatan kunjungan ke perusahaan/industri'
            ]
        ];

        $gallery_sections = [];

        foreach ($categories as $key => $category) {
            // Gunakan key yang sama dengan yang ada di database
            if (isset($galleries[$key]) && $galleries[$key]->count() > 0) {
                $gallery_sections[$key] = [
                    'title' => $category['title'],
                    'description' => $category['description'],
                    'images' => $galleries[$key]->map(function($gallery) {
                        return [
                            'id' => $gallery->id,
                            'url' => $gallery->image_url,
                            'alt' => $gallery->title,
                            'title' => $gallery->title,
                            'description' => $gallery->description
                        ];
                    })->toArray()
                ];
            }
        }

        return view('gallery', compact('gallery_sections'));
    }

    /**
     * Mengambil data satu galeri untuk modal edit di admin.
     */
    public function show($id): JsonResponse
    {
        $gallery = Gallery::findOrFail($id);
        return response()->json($gallery);
    }

    /**
     * Menyimpan data galeri baru ke database.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:Seminar,Pelatihan,Kunjungan Industri',
            // Validasi: Wajib salah satu, URL atau upload file
            'image_url' => 'nullable|required_without:image_upload|url|max:255',
            'image_upload' => 'nullable|required_without:image_url|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
        
        // Jika ada file yang di-upload, simpan dan dapatkan URL-nya
        if ($request->hasFile('image_upload')) {
            $path = $request->file('image_upload')->store('gallery', 'public');
            $validated['image_url'] = Storage::url($path);
        }

        // Otomatis atur status menjadi aktif (true)
        $validated['is_active'] = true;

        $gallery = Gallery::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Gambar berhasil ditambahkan',
            'data' => $gallery
        ], 201);
    }

    /**
     * Memperbarui data galeri yang sudah ada.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $gallery = Gallery::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:Seminar,Pelatihan,Kunjungan Industri',
            // Validasi saat update
            'image_url' => 'nullable|required_without:image_upload|url|max:255',
            'image_upload' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
        
        // Jika ada file baru yang di-upload
        if ($request->hasFile('image_upload')) {
            // Hapus gambar lama jika ada dan merupakan file lokal
            if ($gallery->image_url && str_starts_with($gallery->image_url, '/storage')) {
                Storage::delete('public/' . str_replace('/storage/', '', $gallery->image_url));
            }

            // Simpan gambar baru
            $path = $request->file('image_upload')->store('gallery', 'public');
            $validated['image_url'] = Storage::url($path);
        }

        // Otomatis atur status menjadi aktif (true)
        $validated['is_active'] = true;

        $gallery->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Gambar berhasil diperbarui',
            'data' => $gallery
        ]);
    }

    /**
     * Menghapus data galeri dari database.
     */
    public function destroy($id): JsonResponse
    {
        $gallery = Gallery::findOrFail($id);
        
        // Hapus file dari storage jika ada dan merupakan file lokal
        if ($gallery->image_url && str_starts_with($gallery->image_url, '/storage')) {
            Storage::delete('public/' . str_replace('/storage/', '', $gallery->image_url));
        }

        $gallery->delete();

        return response()->json([
            'success' => true,
            'message' => 'Gambar berhasil dihapus'
        ]);
    }
}