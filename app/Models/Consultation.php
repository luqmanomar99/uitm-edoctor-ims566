<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_no',
        'student_id',
        'doctor_id',
        'service_type',
        'concern_code',
        'concern_label',
        'duration_days',
        'severity_level',
        'habit_details',
        'target_quit_date',
        'prior_medication',
        'symptoms_detail',
        'consult_mode',
        'meeting_link',
        'status',
        'doctor_notes',
        'mc_eligible',
        'mc_days',
        'pickup_status',
    ];

    protected function casts(): array
    {
        return [
            'target_quit_date' => 'date',
            'duration_days' => 'integer',
            'severity_level' => 'integer',
            'mc_days' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ConsultationMessage::class, 'consultation_id')->orderBy('created_at', 'asc');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'consultation_id');
    }

    public function serviceLabel(): string
    {
        if ($this->service_type === 'stress') {
            return 'Stress Consultant';
        } elseif ($this->service_type === 'quit_smoking') {
            return 'Quit Smoking & Vape';
        }
        return 'Doctor Consultation';
    }

    public function serviceBadgeClass(): string
    {
        if ($this->service_type === 'stress') {
            return 'badge-service-stress';
        } elseif ($this->service_type === 'quit_smoking') {
            return 'badge-service-quit';
        }
        return 'badge-service-doctor';
    }

    public function statusBadgeClass(): string
    {
        if ($this->status === 'Waiting') {
            return 'bg-warning-subtle text-warning-emphasis border border-warning-subtle';
        } elseif ($this->status === 'Accepted' || $this->status === 'In Progress') {
            return 'bg-primary-subtle text-primary-emphasis border border-primary-subtle';
        } elseif ($this->status === 'Completed') {
            return 'bg-success-subtle text-success-emphasis border border-success-subtle';
        } elseif ($this->status === 'Cancelled') {
            return 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle';
        }
        return 'bg-light text-dark';
    }

    public function clinicLocation(): string
    {
        if ($this->service_type === 'stress') {
            return 'Counseling Unit, Level 2, Pusat Kesihatan UiTM';
        } elseif ($this->service_type === 'quit_smoking') {
            return 'Quit Clinic Room, Level 1, Pusat Kesihatan UiTM';
        }
        return 'Pharmacy Counter & Medical Clinic, Ground Floor, Pusat Kesihatan UiTM';
    }
}
