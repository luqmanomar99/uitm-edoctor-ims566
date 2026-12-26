<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'sender_id',
        'sender_role',
        'message',
    ];

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class, 'consultation_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function senderRoleLabel(): string
    {
        if ($this->sender_role === 'doctor') {
            return 'Medical Doctor';
        } elseif ($this->sender_role === 'counselor') {
            return 'Stress Counselor';
        } elseif ($this->sender_role === 'quit_consultant') {
            return 'Quit Smoking Officer';
        } elseif ($this->sender_role === 'system') {
            return 'System Notice';
        }
        return 'Student';
    }
}
