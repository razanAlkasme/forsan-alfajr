<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Knight;
use App\Models\Season;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AttendanceService
{
    public function recordAttendance(
        Knight $knight,
        ?User $recorder = null,
        string $method = 'qr',
        ?string $attendedDate = null,
        ?string $notes = null
    ): Attendance {
        return DB::transaction(function () use ($knight, $recorder, $method, $attendedDate, $notes) {
            $lockedKnight = Knight::query()
                ->whereKey($knight->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedKnight->is_active) {
                throw new RuntimeException('حساب هذا الفارس غير نشط حالياً.');
            }

            /** @var Season|null $season */
            $season = Season::query()
                ->where('mosque_id', $lockedKnight->mosque_id)
                ->where('is_active', true)
                ->first();

            if (! $season) {
                throw new RuntimeException('لا يوجد موسم نشط لهذا المسجد حالياً.');
            }

            $date = $attendedDate ? Carbon::parse($attendedDate)->startOfDay() : Carbon::today();
            $dateString = $date->toDateString();

            $alreadyAttended = Attendance::query()
                ->where('knight_id', $lockedKnight->id)
                ->whereDate('attended_date', $dateString)
                ->exists();

            if ($alreadyAttended) {
                throw new RuntimeException('تم تسجيل حضور هذا الفارس مسبقاً لهذا اليوم.');
            }

            $yesterdayString = $date->copy()->subDay()->toDateString();
            $lastDateString = $lockedKnight->last_attended_date?->toDateString();

            if ($lastDateString === $yesterdayString) {
                $newStreak = $lockedKnight->current_streak + 1;
            } else {
                $newStreak = 1;
            }

            $newMaxStreak = max($lockedKnight->max_streak, $newStreak);

            $basePoints = (int) $season->points_per_attendance;
            $bonusPoints = 0;

            if ($season->streak_bonus_every_days > 0 && ($newStreak % $season->streak_bonus_every_days === 0)) {
                $bonusPoints = (int) $season->streak_bonus_points;
            }

            $totalAwardedPoints = $basePoints + $bonusPoints;

            $attendance = Attendance::create([
                'mosque_id' => $lockedKnight->mosque_id,
                'season_id' => $season->id,
                'knight_id' => $lockedKnight->id,
                'recorded_by' => $recorder?->id,
                'attended_date' => $dateString,
                'attended_time' => Carbon::now()->format('H:i:s'),
                'method' => $method,
                'base_points' => $basePoints,
                'bonus_points' => $bonusPoints,
                'total_awarded_points' => $totalAwardedPoints,
                'notes' => $notes,
            ]);

            $lockedKnight->update([
                'total_points' => $lockedKnight->total_points + $totalAwardedPoints,
                'current_streak' => $newStreak,
                'max_streak' => $newMaxStreak,
                'last_attended_date' => $dateString,
            ]);

            return $attendance;
        });
    }
}
