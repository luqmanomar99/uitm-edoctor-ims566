<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = [
        'medicine_code',
        'medicine_name',
        'category',
        'dosage_form',
        'default_dosage',
        'default_frequency',
        'default_duration',
        'indication',
        'stock_qty',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'stock_qty' => 'integer',
        ];
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'medicine_id');
    }

    public function isLowStock(): bool
    {
        return $this->stock_qty <= 10;
    }
}
