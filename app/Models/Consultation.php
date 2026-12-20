<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Consultation record covering Doctor, Stress Consultant, and Quit Smoking & Vape tracks.
 */
class Consultation extends Model
{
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
            'duration_days' => 'integer',
            'severity_level' => 'integer',
            'mc_days' => 'integer',
            'target_quit_date' => 'date',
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
        return $this->hasMany(ConsultationMessage::class)->orderBy('created_at')->orderBy('id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }
}
