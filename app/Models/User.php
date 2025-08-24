<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use App\Notifications\CustomVerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
// Trait yang menyediakan implementasi untuk MustVerifyEmail
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;

class User extends Authenticatable implements MustVerifyEmail
{
    // Gunakan trait HasApiTokens, HasFactory, Notifiable, SoftDeletes, dan MustVerifyEmailTrait
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, MustVerifyEmailTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'nik',
        'phone',
        'address',
        'birth_date',
        'gender',
        'education',
        'programstudi',
        'role',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date', // Menggunakan 'date' lebih cocok jika hanya menyimpan tanggal
        ];
    }

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        // Menggunakan notifikasi kustom Anda
        $this->notify(new CustomVerifyEmail);
    }

    //======================================================================
    // RELASI DATABASE
    //======================================================================

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function createdPrograms()
    {
        return $this->hasMany(Program::class, 'created_by');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'instructor_id');
    }

    //======================================================================
    // SCOPES
    //======================================================================

    public function scopeRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeInstructors($query)
    {
        return $query->where('role', 'instruktur');
    }

    public function scopeParticipants($query)
    {
        return $query->whereIn('role', ['peserta', 'participant']);
    }

    public function scopeVerified($query)
    {
        return $query->whereNotNull('email_verified_at');
    }

    public function scopeUnverified($query)
    {
        return $query->whereNull('email_verified_at');
    }

    //======================================================================
    // ACCESSORS (get...Attribute)
    //======================================================================

    public function getIsVerifiedAttribute()
    {
        return $this->hasVerifiedEmail();
    }

    public function getGenderDisplayAttribute()
    {
        return match($this->gender) {
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
            default => 'Tidak Diketahui'
        };
    }

    public function getRoleDisplayAttribute()
    {
        return match($this->role) {
            'admin' => 'Administrator',
            'instruktur' => 'Instruktur',
            'peserta', 'participant' => 'Peserta',
            default => ucfirst($this->role)
        };
    }
    
    public function getDashboardUrlAttribute()
    {
        return match($this->role) {
            'admin' => '/admin/dashboard',
            'instruktur' => '/instruktur/dashboard',
            'peserta', 'participant' => '/dashboard/peserta',
            default => '/dashboard'
        };
    }

    //======================================================================
    // MUTATORS (set...Attribute)
    //======================================================================
    
    public function setNikAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['nik'] = null;
        } else {
            // Hanya simpan angka dari NIK
            $this->attributes['nik'] = preg_replace('/[^0-9]/', '', $value);
        }
    }

    //======================================================================
    // HELPERS
    //======================================================================

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isInstruktur(): bool
    {
        return $this->role === 'instruktur';
    }

    public function isPeserta(): bool
    {
        return in_array($this->role, ['peserta', 'participant']);
    }
}