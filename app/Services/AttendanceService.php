<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\OfficeLocation;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function __construct(
        private GeolocationService $geolocationService
    ) {}

    public function validateShiftWindow(Shift $shift, ?Carbon $now = null): void
    {
        $now = $now ?? now();

        if ($shift->isTooEarly($now)) {
            throw ValidationException::withMessages([
                'time' => sprintf(
                    'Absensi belum dibuka. Silakan absen mulai pukul %s.',
                    $shift->getCheckInWindowStart()->format('H:i')
                ),
            ]);
        }

        if ($shift->isLocked($now)) {
            throw ValidationException::withMessages([
                'time' => sprintf(
                    'Absensi sudah ditutup. Batas waktu masuk shift adalah pukul %s (toleransi %d menit).',
                    $shift->getCheckInDeadline()->format('H:i'),
                    $shift->tolerance_minutes
                ),
            ]);
        }
    }

    public function validateGeolocation(float $latitude, float $longitude): array
    {
        $office = OfficeLocation::active();

        if (! $office) {
            throw ValidationException::withMessages([
                'location' => 'Lokasi kantor belum dikonfigurasi. Hubungi administrator.',
            ]);
        }

        $distance = $this->geolocationService->calculateDistanceMeters(
            $latitude,
            $longitude,
            $office->latitude,
            $office->longitude
        );

        if ($distance > $office->radius_meters) {
            throw ValidationException::withMessages([
                'location' => sprintf(
                    'Anda berada di luar area absensi (%.0f m dari kantor, maksimal %d m). Pindah ke lokasi kantor untuk absen.',
                    $distance,
                    $office->radius_meters
                ),
            ]);
        }

        return [
            'distance' => $distance,
            'office' => $office,
        ];
    }

    public function validateEmployee(Employee $employee): void
    {
        if (! $employee->is_active) {
            throw ValidationException::withMessages([
                'employee_id' => 'Karyawan tidak aktif.',
            ]);
        }

        if ($employee->hasCheckedInToday()) {
            throw ValidationException::withMessages([
                'employee_id' => 'Anda sudah melakukan absensi hari ini.',
            ]);
        }
    }

    public function storePhoto(string $base64Photo): string
    {
        if (! preg_match('/^data:image\/(\w+);base64,/', $base64Photo, $matches)) {
            throw ValidationException::withMessages([
                'photo' => 'Format foto tidak valid.',
            ]);
        }

        $extension = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
        $imageData = base64_decode(substr($base64Photo, strpos($base64Photo, ',') + 1));

        if ($imageData === false || strlen($imageData) < 1000) {
            throw ValidationException::withMessages([
                'photo' => 'Foto bukti kehadiran tidak valid atau terlalu kecil.',
            ]);
        }

        $filename = 'attendances/'.now()->format('Y/m/d').'/'.uniqid('att_', true).'.'.$extension;

        Storage::disk('public')->put($filename, $imageData);

        return $filename;
    }
}
