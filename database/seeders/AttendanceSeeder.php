<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\OfficeLocation;
use App\Models\Shift;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $department = Department::query()->create([
            'name' => 'Security GPA',
            'is_active' => true,
        ]);

        $shifts = [
            [
                'name' => 'Shift Pagi',
                'start_time' => '07:00:00',
                'duration_hours' => 7,
                'tolerance_minutes' => 15,
                'early_checkin_minutes' => 30,
            ],
            [
                'name' => 'Shift Siang',
                'start_time' => '14:00:00',
                'duration_hours' => 7,
                'tolerance_minutes' => 15,
                'early_checkin_minutes' => 30,
            ],
            [
                'name' => 'Shift Malam',
                'start_time' => '21:00:00',
                'duration_hours' => 7,
                'tolerance_minutes' => 15,
                'early_checkin_minutes' => 30,
            ],
        ];

        $createdShifts = collect($shifts)->map(fn ($shift) => Shift::query()->create($shift));

        $employees = [
            ['name' => 'Budi Santoso', 'employee_code' => 'SEC-001', 'shift_index' => 0],
            ['name' => 'Ahmad Wijaya', 'employee_code' => 'SEC-002', 'shift_index' => 0],
            ['name' => 'Rudi Hartono', 'employee_code' => 'SEC-003', 'shift_index' => 1],
            ['name' => 'Eko Prasetyo', 'employee_code' => 'SEC-004', 'shift_index' => 1],
            ['name' => 'Joko Susilo', 'employee_code' => 'SEC-005', 'shift_index' => 2],
            ['name' => 'Agus Setiawan', 'employee_code' => 'SEC-006', 'shift_index' => 2],
        ];

        foreach ($employees as $employee) {
            Employee::query()->create([
                'department_id' => $department->id,
                'shift_id' => $createdShifts[$employee['shift_index']]->id,
                'name' => $employee['name'],
                'employee_code' => $employee['employee_code'],
                'is_active' => true,
            ]);
        }

        // Koordinat kantor contoh (Jakarta) — sesuaikan dengan lokasi kantor Anda
        OfficeLocation::query()->create([
            'name' => 'Kantor GPA Security',
            'latitude' => -6.2087634,
            'longitude' => 106.8455990,
            'radius_meters' => 100,
            'is_active' => true,
        ]);
    }
}
