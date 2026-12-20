<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Prescribed medication or wellness/mQuit action step attached to a consultation.
 */
class Prescription extends Model
{
    protected $fillable = [
        'consultation_id',
        'medicine_name',
        'dosage',
        'frequency',
        'duration',
    ];

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }
}
