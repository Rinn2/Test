<?php
namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Enrollment; // Pastikan model Enrollment ada

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil semua pendaftaran (enrollment) milik user
        $enrollments = $user->enrollments()
                            ->with(['program', 'schedule.instructor', 'grades'])
                            ->latest()
                            ->get();

        // Hitung statistik untuk kartu
        $totalPrograms = $enrollments->count();
        $activePrograms = $enrollments->where('status', 'diterima')->count();
        $completedPrograms = $enrollments->where('status', 'lulus')->count();

        // Hitung progres rata-rata
        $totalProgress = 0;
        if ($enrollments->isNotEmpty()) {
            foreach ($enrollments as $enrollment) {
                $totalMeetings = $enrollment->program->total_meetings ?? 8;
                $completedMeetings = $enrollment->grades->count();
                $progress = $totalMeetings > 0 ? ($completedMeetings / $totalMeetings) * 100 : 0;
                $totalProgress += $progress;
            }
            $averageProgress = round($totalProgress / $enrollments->count());
        } else {
            $averageProgress = 0;
        }

        // Ambil data sertifikat (asumsi Anda punya model Certificate)
        // $certificates = $user->certificates()->with('program')->get();
        $certificates = collect(); // Ganti dengan data asli jika sudah ada

        return view('peserta.dashboard', [
            'enrollments' => $enrollments,
            'totalPrograms' => $totalPrograms,
            'activePrograms' => $activePrograms,
            'completedPrograms' => $completedPrograms,
            'averageProgress' => $averageProgress,
            'certificates' => $certificates,
        ]);
    }
}