<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    protected $fillable = [
        'name',
        'start_time',
        'duration_hours',
        'tolerance_minutes',
        'early_checkin_minutes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function getStartTimeToday(): Carbon
    {
        return Carbon::today()->setTimeFromTimeString($this->start_time);
    }

    public function getCheckInWindowStart(): Carbon
    {
        return $this->getStartTimeToday()->copy()->subMinutes($this->early_checkin_minutes);
    }

    public function getCheckInDeadline(): Carbon
    {
        return $this->getStartTimeToday()->copy()->addMinutes($this->tolerance_minutes);
    }

    public function getEndTimeToday(): Carbon
    {
        return $this->getStartTimeToday()->copy()->addHours($this->duration_hours);
    }

    public function isWithinCheckInWindow(?Carbon $now = null): bool
    {
        $now = $now ?? now();

        return $now->between($this->getCheckInWindowStart(), $this->getCheckInDeadline());
    }

    public function isLocked(?Carbon $now = null): bool
    {
        $now = $now ?? now();

        return $now->greaterThan($this->getCheckInDeadline());
    }

    public function isTooEarly(?Carbon $now = null): bool
    {
        $now = $now ?? now();

        return $now->lessThan($this->getCheckInWindowStart());
    }

    public function determineStatus(?Carbon $now = null): string
    {
        $now = $now ?? now();

        return $now->greaterThan($this->getStartTimeToday()) ? 'late' : 'on_time';
    }
}
