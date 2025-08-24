<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Program;
use App\Models\Schedule;
use App\Models\Enrollment;
use App\Models\Gallery; // Add this import

use App\Http\Requests\Admin\CreateUserRequest;
use App\Http\Requests\Admin\DeleteUserRequest;
use App\Http\Requests\Admin\GetUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Http\Requests\Admin\CreateProgramRequest;
use App\Http\Requests\Admin\GetProgramRequest;
use App\Http\Requests\Admin\UpdateProgramRequest;

use App\Http\Requests\Admin\CreateScheduleRequest;
use App\Http\Requests\Admin\UpdateScheduleRequest; 

use App\Http\Requests\Admin\DeleteEnrollmentRequest;
use App\Http\Requests\Admin\UpdateEnrollmentRequest;

use App\Services\Admin\DashboardService;
use App\Services\Admin\UserService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class AdminDashboardController extends Controller
{
    private DashboardService $dashboardService;
    private UserService $userService;

    public function __construct(DashboardService $dashboardService, UserService $userService)
    {
        $this->dashboardService = $dashboardService;
        $this->userService = $userService;
    }

    public function index()
    {
        $dashboardData = $this->dashboardService->getDashboardData();
        
        // Add galleries data explicitly if not provided by service
        if (!isset($dashboardData['galleries'])) {
            $dashboardData['galleries'] = Gallery::orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
        }
        
        return view('admin.dashboard', $dashboardData);
    }

    // ============= USER METHODS =============
    public function createUser(CreateUserRequest $request)
    {
        try {
            $validatedData = $request->validated();
            
            $userData = [
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['password']),
                'role' => $validatedData['role'],
                'nik' => $validatedData['nik'], 
                'email_verified_at' => now(),
            ];

            // Debug log untuk memastikan data
            Log::info('Creating user with data:', $userData);

            $user = User::create($userData);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User berhasil dibuat',
                    'data' => $user
                ], 201);
            }

            return redirect()->back()->with('success', 'User berhasil dibuat');
            
        } catch (\Exception $e) {
            Log::error('Error creating user: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => 'Gagal membuat user: ' . $e->getMessage()], 500)
                : redirect()->back()->withErrors(['error' => 'Gagal membuat user: ' . $e->getMessage()])->withInput();
        }
    }

    public function getUser($id)
    {
        try {
            $user = User::findOrFail($id);
            return response()->json(['success' => true, 'data' => $user]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Pengguna tidak ditemukan'], 404);
        }
    }

    public function updateUser(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            
            $rules = [
                'name' => 'required|string|max:255|min:2',
                'email' => 'required|string|email|max:255|unique:users,email,' . $id,
                'role' => 'required|string|in:admin,instruktur,peserta',
                'nik' => 'nullable|string|size:16|unique:users,nik,' . $id . '|regex:/^[0-9]{16}$/'
            ];
            
            if ($request->filled('password')) {
                $rules['password'] = 'string|min:8';
            }
            
            $validator = Validator::make($request->all(), $rules, [
                'name.required' => 'Nama harus diisi',
                'name.min' => 'Nama minimal 2 karakter',
                'name.max' => 'Nama maksimal 255 karakter',
                'nik.size' => 'NIK harus tepat 16 digit', 
                'nik.unique' => 'NIK sudah terdaftar',
                'nik.regex' => 'NIK harus berupa 16 digit angka',
                'email.required' => 'Email harus diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'password.min' => 'Password minimal 8 karakter',
                'role.required' => 'Role harus dipilih',
                'role.in' => 'Role tidak valid'
            ]);

            if ($validator->fails()) {
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'errors' => $validator->errors()], 422)
                    : redirect()->back()->withErrors($validator)->withInput();
            }

            // Prepare update data
            $updateData = [
                'name' => $request->name,
                'email' => strtolower(trim($request->email)),
                'role' => $request->role,
            ];

            // Handle NIK - normalize and set to null if empty
            if ($request->has('nik')) {
                $nikValue = trim($request->nik);
                if (empty($nikValue)) {
                    $updateData['nik'] = null;
                } else {
                    $cleanNik = preg_replace('/[^0-9]/', '', $nikValue);
                    $updateData['nik'] = empty($cleanNik) ? null : $cleanNik;
                }
            }
            
            // Update password jika diisi
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }
            
            // Debug log
            Log::info('Updating user with data:', $updateData);
            
            $user->update($updateData);

            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => 'User berhasil diperbarui', 'data' => $user])
                : redirect()->back()->with('success', 'User berhasil diperbarui');
                
        } catch (\Exception $e) {
            Log::error('Error updating user: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => 'Gagal memperbarui user: ' . $e->getMessage()], 500)
                : redirect()->back()->withErrors(['error' => 'Gagal memperbarui user: ' . $e->getMessage()])->withInput();
        }
    }

    public function deleteUser(DeleteUserRequest $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => 'User berhasil dihapus'])
                : redirect()->back()->with('success', 'User berhasil dihapus');
        } catch (\Exception $e) {
            Log::error('Error deleting user: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => 'Gagal menghapus user: ' . $e->getMessage()], 500)
                : redirect()->back()->withErrors(['error' => 'Gagal menghapus user: ' . $e->getMessage()])->withInput();
        }
    }

    // ============= PROGRAM METHODS =============
    public function createProgram(CreateProgramRequest $request)
    {
        try {
            $program = Program::create($request->validated());

            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => 'Program berhasil dibuat', 'data' => $program], 201)
                : redirect()->back()->with('success', 'Program berhasil dibuat');
        } catch (\Exception $e) {
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => 'Gagal membuat program: ' . $e->getMessage()], 422)
                : redirect()->back()->withErrors(['error' => 'Gagal membuat program: ' . $e->getMessage()])->withInput();
        }
    }

    public function getProgram($id)
    {
        $program = Program::find($id);

        return $program
            ? response()->json(['success' => true, 'data' => $program])
            : response()->json(['success' => false, 'message' => 'Program tidak ditemukan'], 404);
    }

    public function updateProgram(UpdateProgramRequest $request, $id)
    {
        try {
            $program = Program::findOrFail($id);
            $program->update($request->validated());

            return response()->json(['success' => true, 'message' => 'Program berhasil diperbarui', 'data' => $program]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui program: ' . $e->getMessage()], 500);
        }
    }

    public function deleteProgram($id)
    {
        try {
            $program = Program::find($id);

            if (!$program) {
                return response()->json(['success' => false, 'message' => 'Program tidak ditemukan'], 404);
            }

            if ($program->schedules()->count() > 0) {
                return response()->json(['success' => false, 'message' => 'Program tidak dapat dihapus karena masih memiliki jadwal. Hapus semua jadwal terlebih dahulu.'], 422);
            }

            if (method_exists($program, 'enrollments')) {
                $activeEnrollments = $program->enrollments()->where('status', '!=', 'ditolak')->count();
                if ($activeEnrollments > 0) {
                    return response()->json(['success' => false, 'message' => 'Program tidak dapat dihapus karena masih memiliki peserta aktif'], 422);
                }
            }

            $program->delete();

            return response()->json(['success' => true, 'message' => 'Program berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus program: ' . $e->getMessage()], 500);
        }
    }

    // ============= SCHEDULE METHODS =============
    public function createSchedule(CreateScheduleRequest $request)
    {
        try {
            $schedule = Schedule::create($request->validated());

            return response()->json(['success' => true, 'message' => 'Jadwal berhasil dibuat', 'data' => $schedule], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal membuat jadwal: ' . $e->getMessage()], 500);
        }
    }

    public function getSchedule($id)
    {
        try {
            $schedule = Schedule::find($id);

            return $schedule
                ? response()->json(['success' => true, 'data' => $schedule])
                : response()->json(['success' => false, 'message' => 'Jadwal tidak ditemukan'], 404);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal mengambil data jadwal: ' . $e->getMessage()], 500);
        }
    }

    public function updateSchedule(UpdateScheduleRequest $request, $id)
    {
        try {
            $schedule = Schedule::findOrFail($id);
            $schedule->update($request->validated());

            return response()->json(['success' => true, 'message' => 'Jadwal berhasil diperbarui', 'data' => $schedule]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui jadwal: ' . $e->getMessage()], 500);
        }
    }

    public function deleteSchedule($id)
    {
        try {
            $schedule = Schedule::find($id);

            return $schedule
                ? tap($schedule)->delete() && response()->json(['success' => true, 'message' => 'Jadwal berhasil dihapus'])
                : response()->json(['success' => false, 'message' => 'Jadwal tidak ditemukan'], 404);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus jadwal: ' . $e->getMessage()], 500);
        }
    }
    
    // ============= ENROLLMENT METHODS =============
    public function deleteEnrollment(DeleteEnrollmentRequest $request, $id)
    {
        try {
            $enrollment = Enrollment::findOrFail($id);
            $enrollment->delete();
            return response()->json(['success' => true, 'message' => 'Pendaftaran berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }
    
    public function updateEnrollment(UpdateEnrollmentRequest $request, $id)
    {
        try {
            $enrollment = Enrollment::findOrFail($id);
            $validated = $request->validated();

            if (!array_key_exists('status', $validated) || is_null($validated['status']) || trim($validated['status']) === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'Status field is required.'
                ], 422);
            }

            $updateData = [
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ];

            if (in_array($validated['status'], ['lulus', 'dropout'])) {
                $updateData['completion_date'] = now();
            }

            $enrollment->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Status pendaftaran berhasil diperbarui',
                'data' => $enrollment->fresh()->load(['user', 'program', 'schedule'])
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }   
    }

    // ============= GALLERY METHODS =============
    public function createGallery(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'image_url' => 'required|url',
                'category' => 'required|string|in:rekrutmen,belajar,keberangkatan,magang,mitra',
                'is_active' => 'boolean'
            ]);

            $validatedData['is_active'] = $validatedData['is_active'] ?? true;

            $gallery = Gallery::create($validatedData);

            return response()->json([
                'success' => true, 
                'message' => 'Gambar galeri berhasil dibuat', 
                'data' => $gallery
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal membuat gambar galeri: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getGallery($id)
    {
        try {
            $gallery = Gallery::findOrFail($id);
            return response()->json(['success' => true, 'data' => $gallery]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gambar galeri tidak ditemukan'], 404);
        }
    }

    public function updateGallery(Request $request, $id)
    {
        try {
            $gallery = Gallery::findOrFail($id);
            
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'image_url' => 'required|url',
                'category' => 'required|string|in:rekrutmen,belajar,keberangkatan,magang,mitra',
                'is_active' => 'boolean'
            ]);

            $validatedData['is_active'] = $validatedData['is_active'] ?? true;

            $gallery->update($validatedData);

            return response()->json([
                'success' => true, 
                'message' => 'Gambar galeri berhasil diperbarui', 
                'data' => $gallery
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal memperbarui gambar galeri: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteGallery($id)
    {
        try {
            $gallery = Gallery::findOrFail($id);
            $gallery->delete();

            return response()->json(['success' => true, 'message' => 'Gambar galeri berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal menghapus gambar galeri: ' . $e->getMessage()
            ], 500);
        }
    }
}