<?php

namespace App\Models;

use App\Support\PortalHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User model representing UiTM Students and Pusat Kesihatan UiTM Specialists.
 */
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
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function consultations(): HasMany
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

    public function isStaff(): bool
    {
        return in_array($this->role, ['doctor', 'counselor', 'quit_consultant'], true);
    }

    public function serviceType(): string
    {
        return PortalHelper::roleToService($this->role);
    }

    public function roleLabel(): string
    {
        return PortalHelper::getRoleLabel($this->role);
    }
}
