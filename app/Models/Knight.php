<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Knight extends Model
{
    use HasFactory;

    protected $fillable = [
        'mosque_id',
        'full_name',
        'age',
        'guardian_phone',
        'qr_token',
        'total_points',
        'current_streak',
        'max_streak',
        'last_attended_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'last_attended_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function mosque(): BelongsTo
    {
        return $this->belongsTo(Mosque::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}
