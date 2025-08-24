<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Refresh user data dari database
        $user = \App\Models\User::find($user->id);
        if (!$user) {
            return redirect()->route('login')->with('error', 'User tidak ditemukan.');
        }
        
        return view('profile.show', compact('user'));
    }

    /**
     * Update data profil user.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    Rule::unique('users')->ignore($user->id),
                ],
                'password' => 'nullable|string|min:8|confirmed',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
                'birth_date' => 'nullable|date|before:today',
                'pekerjaan' => 'nullable|string|in:Belum/Tidak Bekerja,Mengurus Rumah Tangga,Pelajar/Mahasiswa,Pensiunan,Pegawai Negeri Sipil,Industri,Kontruksi,Transportasi,Karyawan Swasta,Karyawan BUMN,Karyawan BUMD,Karyawan Honorer,Dosen,Guru,Arsitek,Akuntan,Pialang,Wiraswasta,Lainnya',
                'gender' => 'nullable|in:L,P',
                'education' => 'nullable|string|in:SD,SMP,SMA/SMK,D3,S1,S2,S3',
                'programstudi' => 'nullable|string|max:255',
                'nik' => 'nullable|string|max:16|regex:/^[0-9]{16}$/|unique:users,nik,' . $user->id,
            ], [
                'name.required' => 'Nama wajib diisi.',
                'nik.regex' => 'Format NIK tidak valid. NIK harus 16 digit angka.',
                'nik.max' => 'NIK tidak boleh lebih dari 16 karakter.',
                'name.max' => 'Nama tidak boleh lebih dari 255 karakter.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah digunakan oleh pengguna lain.',
                'password.min' => 'Password minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
                'phone.max' => 'Nomor telepon tidak boleh lebih dari 20 karakter.',
                'address.max' => 'Alamat tidak boleh lebih dari 500 karakter.',
                'birth_date.date' => 'Format tanggal lahir tidak valid.',
                'birth_date.before' => 'Tanggal lahir harus sebelum hari ini.',
                'gender.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',
                'education.in' => 'Pendidikan harus salah satu dari: SD, SMP, SMA/SMK, D3, S1, S2, S3.',
            ]);

            // Ambil fresh instance dari database
            $user = \App\Models\User::find($user->id);
            
            // Gunakan database transaction untuk memastikan data integrity
            DB::transaction(function () use ($user, $validated) {
                // Update field wajib
                $user->name = $validated['name'];
                $user->email = $validated['email'];
                
                // Update field optional - gunakan null coalescing untuk menghindari error
                $user->phone = $validated['phone'] ?? null;
                $user->address = $validated['address'] ?? null;
                $user->birth_date = $validated['birth_date'] ?? null;
                $user->gender = $validated['gender'] ?? null;
                $user->education = $validated['education'] ?? null;
                $user->programstudi = $validated['programstudi'] ?? null;
                $user->nik = $validated['nik'] ?? null;
                $user->pekerjaan = $validated['pekerjaan'] ?? null;

                // Update password jika diisi
                if (!empty($validated['password'])) {
                    $user->password = Hash::make($validated['password']);
                }

                // Debug log sebelum save
                Log::info('Data yang akan disave:', [
                    'name' => $user->name,
                    'email' => $user->email,
                    'nik' => $user->nik,
                    'phone' => $user->phone,
                    'address' => $user->address,
                    'birth_date' => $user->birth_date,
                    'gender' => $user->gender,
                    'education' => $user->education,
                    'programstudi' => $user->programstudi,
                    'pekerjaan' => $user->pekerjaan,
                ]);

                $result = $user->save();
                
                // Debug log hasil save
                Log::info('Save result:', ['result' => $result]);
                
                if (!$result) {
                    throw new Exception('Gagal menyimpan data user.');
                }
            });

            return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
            
        } catch (Exception $e) {
            Log::error('Error updating profile:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id ?? null,
                'validated_data' => $validated ?? null,
            ]);
            
            return redirect()->back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Terjadi kesalahan saat memperbarui profil: ' . $e->getMessage());
        }
    }
}