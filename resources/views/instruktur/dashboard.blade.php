@extends('layouts.dashboard')
@section('title', 'Dashboard Instruktur')

{{-- Perbaikan: Tutup @if dengan @endif --}}
@if(request()->is('instruktur*'))
    @vite('resources/js/instruktur.js')
@endif

@section('content')

<div class="min-h-screen bg-gray-50">
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-3">
                    <i data-lucide="graduation-cap" class="h-8 w-8 text-green-600"></i>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Dashboard Instruktur</h1>
                        <p class="text-sm text-gray-600">Selamat datang, {{ Auth::user()->name }}</p>
                    </div>
                </div>
               
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100">
                        <i data-lucide="calendar" class="h-6 w-6 text-blue-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Jadwal</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalMySchedules }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100">
                        <i data-lucide="play-circle" class="h-6 w-6 text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Jadwal Aktif</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $activeSchedules }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100">
                        <i data-lucide="users" class="h-6 w-6 text-yellow-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Siswa</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalStudents }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100">
                        <i data-lucide="check-circle" class="h-6 w-6 text-purple-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Jadwal Selesai</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $completedSchedules }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Aktivitas Terbaru</h2>
            <div class="space-y-4">
                @foreach($recentActivities as $activity)
                <div class="flex items-center space-x-3">
                    <div class="p-2 rounded-full bg-{{ $activity['color'] }}-100">
                        <i data-lucide="{{ $activity['icon'] }}" class="h-4 w-4 text-{{ $activity['color'] }}-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-900">{{ $activity['message'] }}</p>
                        <p class="text-xs text-gray-500">{{ $activity['time'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm c">
            <div class="border-b border-gray-200 ">
                <nav class="flex space-x-8" aria-label="Tabs">
                    <button class="tab-button active whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="schedules">
                        <i data-lucide="calendar" class="h-4 w-4 inline mr-2"></i>
                        Jadwal Saya
                    </button>
                    <button class="tab-button whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="students">
                        <i data-lucide="users" class="h-4 w-4 inline mr-2"></i>
                        Siswa
                    </button>
                    <button class="tab-button whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="programs">
                        <i data-lucide="book-open" class="h-4 w-4 inline mr-2"></i>
                        Program
                    </button>
                    <button class="tab-button whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="grades">
                        <i data-lucide="award" class="h-4 w-4 inline mr-2"></i>
                        Input Nilai
                    </button>
                </nav>
            </div>

            <div id="schedules-tab" class="tab-content hidden">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4 ">
                        <h3 class="text-lg font-semibold text-gray-900">Jadwal Mengajar</h3>
                        <button id="refresh-schedules" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                            <i data-lucide="refresh-cw" class="h-4 w-4 inline mr-2"></i>
                            Refresh
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peserta</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($mySchedules as $schedule)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $schedule->title }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $schedule->program->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ \Carbon\Carbon::parse($schedule->start_date)->format('d M Y') }} - 
                                        {{ \Carbon\Carbon::parse($schedule->end_date)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $schedule->location ?? 'Online' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $schedule->enrollments->where('status', 'diterima')->count() }}/{{ $schedule->max_participants ?? 'Unlimited' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $now = now();
                                            $startDate = \Carbon\Carbon::parse($schedule->start_date);
                                            $endDate = \Carbon\Carbon::parse($schedule->end_date);
                                            
                                            if ($now < $startDate) {
                                                $status = 'upcoming';
                                                $statusText = 'Akan Datang';
                                                $statusColor = 'blue';
                                            } elseif ($now >= $startDate && $now <= $endDate) {
                                                $status = 'active';
                                                $statusText = 'Aktif';
                                                $statusColor = 'green';
                                            } else {
                                                $status = 'completed';
                                                $statusText = 'Selesai';
                                                $statusColor = 'gray';
                                            }
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button class="text-blue-600 hover:text-blue-900 mr-3 view-schedule-btn" data-id="{{ $schedule->id }}">
                                            <i data-lucide="eye" class="h-4 w-4 inline"></i>
                                        </button>
                                        <button class="text-green-600 hover:text-green-900 mr-3 edit-schedule-btn" data-id="{{ $schedule->id }}">
                                            <i data-lucide="edit" class="h-4 w-4 inline"></i>
                                        </button>
                                        <button class="text-purple-600 hover:text-purple-900 export-students-btn" data-id="{{ $schedule->id }}">
                                            <i data-lucide="download" class="h-4 w-4 inline"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="students-tab" class="tab-content" style="display: none;">
    <div class="p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Manajemen Siswa</h3>
            <div class="flex space-x-2">
                <select id="filter-schedule" class="border border-gray-300 rounded-md px-3 py-2 text-sm">
                    <option value="">Semua Jadwal</option>
                    @foreach($mySchedules as $schedule)
                    <option value="{{ $schedule->id }}">{{ $schedule->title }}</option>
                    @endforeach
                </select>
                <select id="filter-status" class="border border-gray-300 rounded-md px-3 py-2 text-sm">
                    <option value="">Semua Status</option>
                    <option value="pending">Menunggu</option>
                    <option value="diterima">Diterima</option>
                    <option value="ditolak">Ditolak</option>
                    <option value="lulus">Lulus</option>
                    <option value="tidak_lulus">Tidak Lulus</option>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jadwal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Akhir</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progress</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Daftar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($enrollments as $enrollment)
                    <tr class="enrollment-row" data-schedule-id="{{ $enrollment->schedule_id }}" data-status="{{ $enrollment->status }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-8 w-8 bg-green-600 rounded-full flex items-center justify-center">
                                    <span class="text-white text-xs font-medium">{{ substr($enrollment->user->name, 0, 1) }}</span>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $enrollment->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $enrollment->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $enrollment->program->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $enrollment->schedule->title }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($enrollment->status === 'diterima') bg-green-100 text-green-800
                                @elseif($enrollment->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($enrollment->status === 'ditolak') bg-red-100 text-red-800
                                @elseif($enrollment->status === 'lulus') bg-blue-100 text-blue-800
                                @elseif($enrollment->status === 'tidak_lulus') bg-gray-100 text-gray-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ $enrollment->status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @if($enrollment->final_grade)
                                <span class="font-medium {{ $enrollment->final_grade >= 75 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $enrollment->final_grade }}
                                    @if($enrollment->final_grade >= 90) (A)
                                    @elseif($enrollment->final_grade >= 80) (B)
                                    @elseif($enrollment->final_grade >= 75) (C)
                                    @elseif($enrollment->final_grade >= 60) (D)
                                    @else (E)
                                    @endif
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @php
                                $totalMeetings = $enrollment->program->total_meetings ?? 8;
                                $completedMeetings = $enrollment->grades->count();
                                $progressPercentage = $totalMeetings > 0 ? round(($completedMeetings / $totalMeetings) * 100) : 0;
                            @endphp
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $progressPercentage }}%"></div>
                                </div>
                                <span class="ml-2 text-xs">{{ $completedMeetings }}/{{ $totalMeetings }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $enrollment->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button class="text-blue-600 hover:text-blue-900 mr-3 view-progress-btn" data-id="{{ $enrollment->id }}" title="Lihat Progress">
                                <i data-lucide="bar-chart-3" class="h-4 w-4 inline"></i>
                            </button>
                            <button class="text-green-600 hover:text-green-900 mr-3 edit-enrollment-btn" data-id="{{ $enrollment->id }}" title="Edit Status">
                                <i data-lucide="edit" class="h-4 w-4 inline"></i>
                            </button>
                            @if($enrollment->isCompleted())
                                <button class="text-purple-600 hover:text-purple-900 generate-certificate-btn" data-id="{{ $enrollment->id }}" title="Generate Sertifikat">
                                    <i data-lucide="award" class="h-4 w-4 inline"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

            <div id="programs-tab" class="tab-content" style="display: none;">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Program yang Diampu</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($programs as $program)
                        <div class="bg-white border rounded-lg p-6 hover:shadow-lg transition-shadow">
                            <div class="flex items-center mb-4">
                                <div class="p-3 rounded-full bg-green-100">
                                    <i data-lucide="book-open" class="h-6 w-6 text-green-600"></i>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-lg font-semibold text-gray-900">{{ $program->name }}</h4>
                                    <p class="text-sm text-gray-500">{{ $program->level }}</p>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mb-4">{{ Str::limit($program->description, 100) }}</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="flex items-center">
                                        <i data-lucide="users" class="h-4 w-4 text-gray-500 mr-1"></i>
                                        <span class="text-sm text-gray-600">{{ $program->enrollments_count }} siswa</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i data-lucide="calendar" class="h-4 w-4 text-gray-500 mr-1"></i>
                                        <span class="text-sm text-gray-600">{{ $program->schedules->count() }} jadwal</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div id="grades-tab" class="tab-content" style="display: none;">
    <div class="p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Input Nilai Siswa</h3>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Form Input Nilai -->
            <div class="bg-white border rounded-lg p-6">
                <h4 class="text-md font-semibold text-gray-900 mb-4">Formulir Input Nilai</h4>
<form id="grade-form" action="{{ route('instruktur.grades.store') }}" method="POST">                    @csrf
                    <div class="mb-4">
                        <label for="enrollment-select" class="block text-sm font-medium text-gray-700 mb-1">Pilih Siswa</label>
                        <select id="enrollment-select" name="enrollment_id" class="w-full border border-gray-300 rounded-md px-3 py-2">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($enrollments->where('status', 'diterima') as $enrollment)
                                <option value="{{ $enrollment->id }}">
                                    {{ $enrollment->user->name }} - {{ $enrollment->program->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="meeting-number" class="block text-sm font-medium text-gray-700 mb-1">Pertemuan Ke-</label>
                        <input type="number" id="meeting-number" name="meeting_number" class="w-full border border-gray-300 rounded-md px-3 py-2" min="1">
                    </div>
                    <div class="mb-4">
                        <label for="grade" class="block text-sm font-medium text-gray-700 mb-1">Nilai (0-100)</label>
                        <input type="number" id="grade" name="grade" class="w-full border border-gray-300 rounded-md px-3 py-2" min="0" max="100">
                    </div>
                    <div class="mb-4">
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                        <textarea id="notes" name="notes" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2"></textarea>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                        <i data-lucide="save" class="h-4 w-4 inline mr-2"></i>
                        Simpan Nilai
                    </button>
                </form>
            </div>

            <!-- Daftar Nilai -->
            <div class="bg-white border rounded-lg p-6">
                <h4 class="text-md font-semibold text-gray-900 mb-4">
                    Daftar Nilai <span id="student-name-for-grades"></span>
                </h4>
                <div id="grades-list" class="overflow-x-auto">
                    <p class="text-sm text-gray-500">Pilih siswa untuk melihat nilai yang sudah ada.</p>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection