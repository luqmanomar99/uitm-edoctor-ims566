<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'uitm_id',
        'full_name',
        'email',
        'password',
        'phone',
        'faculty',
        'role',
        'specialty_title',
        'is_first_login',
        'activated_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_first_login' => 'boolean',
            'activated_at' => 'datetime',
        ];
    }

    // Check role helpers
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['doctor', 'counselor', 'quit_consultant'], true);
    }

    public function roleLabel(): string
    {
        if ($this->role === 'doctor') {
            return 'Medical Doctor';
        } elseif ($this->role === 'counselor') {
            return 'Stress Counselor';
        } elseif ($this->role === 'quit_consultant') {
            return 'Quit Smoking Officer';
        } elseif ($this->role === 'admin') {
            return 'Portal Admin';
        }
        return 'Student';
    }

    public function serviceTypeForRole(): string
    {
        if ($this->role === 'counselor') {
            return 'stress';
        } elseif ($this->role === 'quit_consultant') {
            return 'quit_smoking';
        }
        return 'doctor';
    }

    // Relationships
    public function studentConsultations(): HasMany
    {
        return $this->hasMany(Consultation::class, 'student_id');
    }

    public function assignedConsultations(): HasMany
    {
        return $this->hasMany(Consultation::class, 'doctor_id');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'author_id');
    }
}
