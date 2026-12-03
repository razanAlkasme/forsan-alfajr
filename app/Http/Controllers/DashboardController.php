<?php

namespace App\Http\Controllers;

use App\Models\Knight;
use App\Models\Mosque;
use App\Models\Season;
use App\Models\User;
use App\Services\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class DashboardController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService
    ) {}

    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $knightsQuery = Knight::query()
            ->with('mosque')
            ->orderByDesc('total_points')
            ->orderBy('full_name');

        if (! $user->isSuperAdmin()) {
            $knightsQuery->where('mosque_id', $user->mosque_id);
        }

        $knights = $knightsQuery->get();
        $mosques = $user->isSuperAdmin()
            ? Mosque::query()->where('is_active', true)->orderBy('name')->get()
            : Mosque::query()->where('id', $user->mosque_id)->get();

        return view('dashboard.index', [
            'user' => $user,
            'knights' => $knights,
            'mosques' => $mosques,
        ]);
    }

    public function storeMosque(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->isSuperAdmin()) {
            abort(403, 'إضافة المساجد متاحة للمشرف العام فقط.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'neighborhood' => ['nullable', 'string', 'max:100'],
        ]);

        $mosque = Mosque::query()->create([
            'name' => $validated['name'],
            'city' => $validated['city'] ?? null,
            'neighborhood' => $validated['neighborhood'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('status', "تمت إضافة المسجد ({$mosque->name}) بنجاح.");
    }

    public function storeSeason(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->isSuperAdmin() && ! $user->isMosqueAdmin()) {
            abort(403, 'غير مصرح لك بإضافة موسم.');
        }

        $validated = $request->validate([
            'mosque_id' => ['nullable', 'integer', 'exists:mosques,id'],
            'title' => ['required', 'string', 'max:150'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'points_per_attendance' => ['required', 'integer', 'min:1', 'max:1000'],
            'streak_bonus_every_days' => ['required', 'integer', 'min:1', 'max:365'],
            'streak_bonus_points' => ['required', 'integer', 'min:0', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $targetMosqueId = $user->isSuperAdmin()
            ? ($validated['mosque_id'] ?? $user->mosque_id)
            : $user->mosque_id;

        if (! $targetMosqueId) {
            return back()->withErrors(['mosque_id' => 'يجب تحديد المسجد لإضافة الموسم.'])->withInput();
        }

        $isActive = $request->boolean('is_active', true);

        if ($isActive) {
            Season::query()->where('mosque_id', $targetMosqueId)->update(['is_active' => false]);
        }

        $season = Season::query()->create([
            'mosque_id' => $targetMosqueId,
            'title' => $validated['title'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'points_per_attendance' => $validated['points_per_attendance'],
            'streak_bonus_every_days' => $validated['streak_bonus_every_days'],
            'streak_bonus_points' => $validated['streak_bonus_points'],
            'is_active' => $isActive,
        ]);

        return back()->with('status', "تمت إضافة الموسم ({$season->title}) بنجاح.");
    }

    public function storeKnight(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->isSuperAdmin() && ! $user->isMosqueAdmin() && ! $user->isVolunteer()) {
            abort(403, 'غير مصرح لك بإضافة فارس.');
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'mosque_id' => ['nullable', 'integer', 'exists:mosques,id'],
            'qr_token' => ['nullable', 'string', 'max:100', 'unique:knights,qr_token'],
        ]);

        $targetMosqueId = $user->isSuperAdmin()
            ? ($validated['mosque_id'] ?? $user->mosque_id)
            : $user->mosque_id;

        if (! $targetMosqueId) {
            return back()->withErrors(['mosque_id' => 'يجب تحديد المسجد لإضافة الفارس.'])->withInput();
        }

        $qrToken = $validated['qr_token'] ?? ('QR-' . strtoupper(Str::random(8)));

        Knight::query()->create([
            'mosque_id' => $targetMosqueId,
            'full_name' => $validated['full_name'],
            'qr_token' => $qrToken,
            'is_active' => true,
            'current_streak' => 0,
            'max_streak' => 0,
            'total_points' => 0,
        ]);

        return back()->with('status', "تمت إضافة الفارس ({$validated['full_name']}) بنجاح برمز QR: {$qrToken}");
    }

    public function recordAttendance(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->isSuperAdmin() && ! $user->isMosqueAdmin() && ! $user->isVolunteer()) {
            abort(403, 'غير مصرح لك بتسجيل الحضور.');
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
            return back()->withErrors([
                'attendance' => 'لا يمكنك تسجيل حضور لفارس يتبع لمسجد آخر.',
            ])->withInput();
        }

        try {
            $this->attendanceService->recordAttendance(
                knight: $knight,
                recorder: $user,
                method: $validated['method'] ?? 'manual',
                attendedDate: $validated['attended_date'] ?? null,
                notes: $validated['notes'] ?? null,
            );

            $knight->refresh();

            return back()->with(
                'status',
                "تم تسجيل حضور ({$knight->full_name}) — النقاط الكلية: {$knight->total_points} | السلسلة الحالية: {$knight->current_streak}"
            );
        } catch (RuntimeException $e) {
            return back()->withErrors([
                'attendance' => $e->getMessage(),
            ])->withInput();
        }
    }
}
