@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <!-- Contact Section -->
    <section id="kontak" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Hubungi Kami</h2>
                <p class="text-xl text-gray-600">Siap membantu perjalanan pelatihan Anda</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-lg shadow-md text-center p-8 border-2 border-gray-100 hover:border-blue-200 transition-colors">
                    <i data-lucide="map-pin" class="h-8 w-8 text-blue-600 mx-auto mb-4"></i>
                    <h3 class="font-semibold text-gray-900 mb-2">Alamat</h3>
                    <p class="text-gray-600">Jl. Kerkof No.35A, Cibeber, Kec. Cimahi Sel., Kota Cimahi,<br /> Jawa Barat 40532</p>
                </div>
                <div class="bg-white rounded-lg shadow-md text-center p-8 border-2 border-gray-100 hover:border-green-200 transition-colors">
                    <i data-lucide="phone" class="h-8 w-8 text-green-600 mx-auto mb-4"></i>
                    <h3 class="font-semibold text-gray-900 mb-2">Telepon</h3>
                    <p class="text-gray-600">0821-1900-1500<br /></p>
                </div>
                <div class="bg-white rounded-lg shadow-md text-center p-8 border-2 border-gray-100 hover:border-purple-200 transition-colors">
                    <i data-lucide="mail" class="h-8 w-8 text-purple-600 mx-auto mb-4"></i>
                    <h3 class="font-semibold text-gray-900 mb-2">Email</h3>
                    <p class="text-gray-600">sekolahanid@gmail.com<br /></p>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    // Initialize Lucide icons
    lucide.createIcons();
</script>
@endsection