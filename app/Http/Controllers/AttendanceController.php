<?php

namespace App\Http\Controllers;

use App\Models\Knight;
use App\Models\User;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class AttendanceController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService
    ) {}

    public function store(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->isSuperAdmin() && ! $user->isMosqueAdmin() && ! $user->isVolunteer()) {
            return response()->json([
                'message' => 'غير مصرح لك بتسجيل الحضور.',
            ], 403);
        }

        $validated = $request->validate([
            'knight_id' => ['required_without:qr_token', 'nullable', 'integer', 'exists:knights,id'],
            'qr_token' => ['required_without:knight_id', 'nullable', 'string', 'exists:knights,qr_token'],
            'method' => ['nullable', 'in:qr,manual'],
            'attended_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $knight = isset($validated['knight_id'])
            ? Knight::query()->findOrFail($validated['knight_id'])
            : Knight::query()->where('qr_token', $validated['qr_token'])->firstOrFail();

        if (! $user->isSuperAdmin() && (int) $user->mosque_id !== (int) $knight->mosque_id) {
            return response()->json([
                'message' => 'لا يمكنك تسجيل حضور لفارس يتبع لمسجد آخر.',
            ], 403);
        }

        try {
            $attendance = $this->attendanceService->recordAttendance(
                knight: $knight,
                recorder: $user,
                method: $validated['method'] ?? 'qr',
                attendedDate: $validated['attended_date'] ?? null,
                notes: $validated['notes'] ?? null,
            );

            $knight->refresh();

            return response()->json([
                'message' => 'تم تسجيل الحضور بنجاح.',
                'data' => [
                    'attendance' => $attendance,
                    'knight' => [
                        'id' => $knight->id,
                        'full_name' => $knight->full_name,
                        'total_points' => $knight->total_points,
                        'current_streak' => $knight->current_streak,
                        'max_streak' => $knight->max_streak,
                        'last_attended_date' => $knight->last_attended_date?->toDateString(),
                    ],
                ],
            ], 201);
        } catch (RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
