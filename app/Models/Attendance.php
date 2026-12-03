<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'mosque_id',
        'season_id',
        'knight_id',
        'recorded_by',
        'attended_date',
        'attended_time',
        'method',
        'base_points',
        'bonus_points',
        'total_awarded_points',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'attended_date' => 'date',
        ];
    }

    public function mosque(): BelongsTo
    {
        return $this->belongsTo(Mosque::class);
    }

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    public function knight(): BelongsTo
    {
        return $this->belongsTo(Knight::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
