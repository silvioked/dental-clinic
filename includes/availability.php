<?php
/**
 * Compute available time slots for a date and dentist from clinic_hours and existing appointments.
 */
require_once __DIR__ . '/../config/config.php';

function getClinicHours(PDO $pdo): array {
    $stmt = $pdo->query("SELECT day_of_week, open_time, close_time FROM clinic_hours ORDER BY day_of_week");
    $hours = [];
    while ($row = $stmt->fetch()) {
        $hours[(int) $row['day_of_week']] = ['open' => $row['open_time'], 'close' => $row['close_time']];
    }
    return $hours;
}

function getAvailableSlots(PDO $pdo, string $date, int $dentistId, int $durationMinutes): array {
    $clinicHours = getClinicHours($pdo);
    $dayOfWeek = (int) date('w', strtotime($date)); // 0=Sun, 6=Sat
    if (!isset($clinicHours[$dayOfWeek])) {
        return [];
    }
    $open = $clinicHours[$dayOfWeek]['open'];
    $close = $clinicHours[$dayOfWeek]['close'];

    $slotDuration = SLOT_DURATION_MINUTES;
    $slots = [];
    $start = strtotime($date . ' ' . $open);
    $end = strtotime($date . ' ' . $close);
    $now = time();

    for ($t = $start; $t + $durationMinutes * 60 <= $end; $t += $slotDuration * 60) {
        $slotStart = date('H:i', $t);
        $slotEnd = date('H:i', $t + $durationMinutes * 60);
        if ($t >= $now) {
            $slots[] = ['start' => $slotStart, 'end' => $slotEnd];
        }
    }

    $stmt = $pdo->prepare("
        SELECT start_time, end_time FROM appointments
        WHERE dentist_id = ? AND appointment_date = ? AND status NOT IN ('cancelled')
    ");
    $stmt->execute([$dentistId, $date]);
    $booked = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($slots as $i => $slot) {
        $slotStart = strtotime($date . ' ' . $slot['start']);
        $slotEnd = strtotime($date . ' ' . $slot['end']);
        foreach ($booked as $b) {
            $bStart = strtotime($date . ' ' . $b['start_time']);
            $bEnd = strtotime($date . ' ' . $b['end_time']);
            if ($slotStart < $bEnd && $slotEnd > $bStart) {
                unset($slots[$i]);
                break;
            }
        }
    }

    return array_values($slots);
}
