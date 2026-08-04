<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'nisn',
    'company_id',
])]

#[Hidden([
    'password',
    'remember_token',
])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Relasi User ke Company.
     *
     * Satu user dapat berada pada satu perusahaan/tempat PKL.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Mengecek apakah user memiliki role tertentu.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Mengecek apakah user adalah siswa.
     */
    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    /**
     * Mengecek apakah user adalah guru.
     */
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    /**
     * Mengecek apakah user adalah hubin.
     */
    public function isHubin(): bool
    {
        return $this->role === 'hubin';
    }

    /**
     * Mengecek apakah user adalah mentor.
     */
    public function isMentor(): bool
    {
        return $this->role === 'mentor';
    }

    /**
     * Pemetaan PKL sebagai siswa.
     */
    public function pklPlacementsAsStudent(): HasMany
    {
        return $this->hasMany(PklPlacement::class, 'student_id');
    }

    /**
     * Pemetaan PKL sebagai mentor perusahaan.
     */
    public function pklPlacementsAsMentor(): HasMany
    {
        return $this->hasMany(PklPlacement::class, 'mentor_id');
    }

    /**
     * Pemetaan PKL sebagai guru pembimbing.
     */
    public function pklPlacementsAsTeacher(): HasMany
    {
        return $this->hasMany(PklPlacement::class, 'teacher_id');
    }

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
        ];
    }
}