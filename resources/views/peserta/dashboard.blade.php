@extends('layouts.dashboard')
@section('title', 'Dashboard Peserta')

{{-- Menambahkan script khusus untuk halaman peserta jika diperlukan --}}
@if(request()->is('peserta*'))
    @vite('resources/js/peserta.js') {{-- Buat file ini jika perlu custom JS --}}
@endif

@section('content')

<div class="min-h-screen bg-gray-50">
    {{-- HEADER --}}
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-3">
                    <i data-lucide="user" class="h-8 w-8 text-blue-600"></i>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Dashboard Peserta</h1>
                        <p class="text-sm text-gray-600">Selamat datang, {{ Auth::user()->name }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- KARTU STATISTIK --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100">
                        <i data-lucide="book-marked" class="h-6 w-6 text-blue-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Program Diikuti</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalPrograms }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100">
                        <i data-lucide="play-circle" class="h-6 w-6 text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Program Aktif</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $activePrograms }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100">
                        <i data-lucide="award" class="h-6 w-6 text-yellow-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Sertifikat Diraih</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $completedPrograms }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100">
                        <i data-lucide="trending-up" class="h-6 w-6 text-purple-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Progres Rata-Rata</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $averageProgress }}%</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- KONTEN UTAMA DENGAN TAB --}}
        <div class="bg-white rounded-lg shadow-sm">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 px-6" aria-label="Tabs">
                    <button class="tab-button active whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="my-programs">
                        <i data-lucide="book-open" class="h-4 w-4 inline mr-2"></i>
                        Program Saya
                    </button>
                    <button class="tab-button whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="certificates">
                        <i data-lucide="award" class="h-4 w-4 inline mr-2"></i>
                        Sertifikat
                    </button>
                </nav>
            </div>

            {{-- TAB 1: DAFTAR PROGRAM SAYA --}}
            <div id="my-programs-tab" class="tab-content">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Daftar Program yang Diikuti</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Instruktur</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jadwal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progres</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($enrollments as $enrollment)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
    <div class="text-sm font-medium text-gray-900">{{ $enrollment->program->name }}</div>
    {{-- Tambahkan ?-> dan berikan nilai default jika null --}}
    <div class="text-sm text-gray-500">{{ $enrollment->schedule?->title ?? 'Jadwal tidak tersedia' }}</div>
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
    {{ $enrollment->schedule?->instructor?->name ?? 'N/A' }}
</td>
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
    {{-- Kita juga perlu cek sebelum mem-format tanggal --}}
    @if($enrollment->schedule)
        {{ \Carbon\Carbon::parse($enrollment->schedule->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($enrollment->schedule->end_date)->format('d M Y') }}
    @else
        -
    @endif
</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($enrollment->status === 'diterima' || $enrollment->status === 'lulus') bg-green-100 text-green-800
                                            @elseif($enrollment->status === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($enrollment->status === 'ditolak' || $enrollment->status === 'tidak_lulus') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ Str::ucfirst(str_replace('_', ' ', $enrollment->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @php
                                            $totalMeetings = $enrollment->program->total_meetings ?? 8;
                                            $completedMeetings = $enrollment->grades->count();
                                            $progressPercentage = $totalMeetings > 0 ? round(($completedMeetings / $totalMeetings) * 100) : 0;
                                        @endphp
                                        <div class="flex items-center">
                                            <div class="w-24 bg-gray-200 rounded-full h-2.5">
                                                <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $progressPercentage }}%"></div>
                                            </div>
                                            <span class="ml-2 text-xs font-medium">{{ $progressPercentage }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="#" class="text-blue-600 hover:text-blue-900">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                        Anda belum terdaftar di program manapun.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- TAB 2: SERTIFIKAT --}}
            <div id="certificates-tab" class="tab-content" style="display: none;">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Sertifikat Saya</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        {{-- Loop untuk sertifikat --}}
                        @forelse($certificates as $certificate)
                        <div class="bg-white border rounded-lg p-6 hover:shadow-lg transition-shadow text-center">
                            <div class="p-4 rounded-full bg-yellow-100 inline-block mb-3">
                                <i data-lucide="award" class="h-8 w-8 text-yellow-600"></i>
                            </div>
                            <h4 class="text-md font-semibold text-gray-900">{{ $certificate->program->name }}</h4>
                            <p class="text-sm text-gray-500 mb-4">Diterbitkan pada: {{ $certificate->issued_date->format('d M Y') }}</p>
                            <a href="{{-- route('certificate.download', $certificate->id) --}}" class="text-sm font-medium text-white bg-green-600 hover:bg-green-700 px-4 py-2 rounded-md inline-block">
                                <i data-lucide="download" class="h-4 w-4 inline mr-1"></i>
                                Unduh
                            </a>
                        </div>
                        @empty
                        <div class="col-span-full text-center py-10">
                             <i data-lucide="award" class="h-12 w-12 mx-auto text-gray-300 mb-2"></i>
                            <p class="text-sm text-gray-500">Anda belum memiliki sertifikat.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection