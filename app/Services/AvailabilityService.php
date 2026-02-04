<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\ClinicHour;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AvailabilityService
{
    public function getClinicHours(): array
    {
        return ClinicHour::orderBy('day_of_week')
            ->get()
            ->keyBy('day_of_week')
            ->map(fn ($h) => ['open' => $h->open_time, 'close' => $h->close_time])
            ->toArray();
    }

    /**
     * Get available time slots for a date and dentist.
     *
     * @param  string  $date  Y-m-d
     * @param  int  $dentistId
     * @param  int  $durationMinutes
     * @return array<array{start: string, end: string}>
     */
    public function getAvailableSlots(string $date, int $dentistId, int $durationMinutes): array
    {
        $clinicHours = $this->getClinicHours();
        $dayOfWeek = (int) Carbon::parse($date)->format('w'); // 0=Sun .. 6=Sat

        if (!isset($clinicHours[$dayOfWeek])) {
            return [];
        }

        $open = $clinicHours[$dayOfWeek]['open'];
        $close = $clinicHours[$dayOfWeek]['close'];
        $slotDuration = config('app.slot_duration_minutes', 30);

        $slots = [];
        $start = Carbon::parse($date.' '.$open);
        $end = Carbon::parse($date.' '.$close);
        $now = Carbon::now();

        for ($t = $start->copy(); $t->copy()->addMinutes($durationMinutes)->lte($end); $t->addMinutes($slotDuration)) {
            $slotStart = $t->format('H:i');
            $slotEnd = $t->copy()->addMinutes($durationMinutes)->format('H:i');
            if ($t->gte($now)) {
                $slots[] = ['start' => $slotStart, 'end' => $slotEnd];
            }
        }

        $booked = Appointment::where('dentist_id', $dentistId)
            ->where('appointment_date', $date)
            ->whereNotIn('status', ['cancelled'])
            ->get(['start_time', 'end_time']);

        foreach ($slots as $i => $slot) {
            $slotStart = Carbon::parse($date.' '.$slot['start']);
            $slotEnd = Carbon::parse($date.' '.$slot['end']);
            foreach ($booked as $b) {
                $bStart = Carbon::parse($date.' '.$b->start_time);
                $bEnd = Carbon::parse($date.' '.$b->end_time);
                if ($slotStart->lt($bEnd) && $slotEnd->gt($bStart)) {
                    unset($slots[$i]);
                    break;
                }
            }
        }

        return array_values($slots);
    }
}
