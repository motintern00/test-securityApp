<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\OfficeLocation;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(
        private AttendanceService $attendanceService
    ) {}

    public function index(): View
    {
        $employees = Employee::query()
            ->with(['department', 'shift'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $office = OfficeLocation::active();

        return view('attendance.index', compact('employees', 'office'));
    }

    public function showEmployee(int $id): JsonResponse
    {
        $employee = Employee::query()
            ->with(['department', 'shift'])
            ->where('is_active', true)
            ->findOrFail($id);

        $shift = $employee->shift;
        $now = now();

        return response()->json([
            'id' => $employee->id,
            'name' => $employee->name,
            'employee_code' => $employee->employee_code,
            'department' => $employee->department->name,
            'shift' => [
                'name' => $shift->name,
                'start_time' => $shift->getStartTimeToday()->format('H:i'),
                'end_time' => $shift->getEndTimeToday()->format('H:i'),
                'check_in_from' => $shift->getCheckInWindowStart()->format('H:i'),
                'check_in_until' => $shift->getCheckInDeadline()->format('H:i'),
                'tolerance_minutes' => $shift->tolerance_minutes,
                'duration_hours' => $shift->duration_hours,
            ],
            'attendance_status' => [
                'already_checked_in' => $employee->hasCheckedInToday(),
                'is_too_early' => $shift->isTooEarly($now),
                'is_locked' => $shift->isLocked($now),
                'is_within_window' => $shift->isWithinCheckInWindow($now),
                'current_time' => $now->format('H:i:s'),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'photo' => ['required', 'string'],
        ]);

        $employee = Employee::query()
            ->with(['department', 'shift'])
            ->findOrFail($validated['employee_id']);

        $shift = $employee->shift;
        $now = now();

        $this->attendanceService->validateEmployee($employee);
        $this->attendanceService->validateShiftWindow($shift, $now);

        $location = $this->attendanceService->validateGeolocation(
            (float) $validated['latitude'],
            (float) $validated['longitude']
        );

        $photoPath = $this->attendanceService->storePhoto($validated['photo']);

        $attendance = Attendance::query()->create([
            'employee_id' => $employee->id,
            'shift_id' => $shift->id,
            'check_in_at' => $now,
            'attendance_date' => $now->toDateString(),
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'distance_meters' => $location['distance'],
            'photo_path' => $photoPath,
            'status' => $shift->determineStatus($now),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil dicatat.',
            'data' => [
                'id' => $attendance->id,
                'employee' => $employee->name,
                'department' => $employee->department->name,
                'shift' => $shift->name,
                'check_in_at' => $attendance->check_in_at->format('d/m/Y H:i:s'),
                'status' => $attendance->status === 'on_time' ? 'Tepat Waktu' : 'Terlambat',
                'distance_meters' => $attendance->distance_meters,
                'photo_url' => asset('storage/'.$attendance->photo_path),
            ],
        ]);
    }

    public function history(): View
    {
        $attendances = Attendance::query()
            ->with(['employee.department', 'shift'])
            ->latest('check_in_at')
            ->paginate(20);

        return view('attendance.history', compact('attendances'));
    }
}
