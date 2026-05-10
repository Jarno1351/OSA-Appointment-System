<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/redirect.php';
require_once __DIR__ . '/../helpers/flash.php';

if (!isset($_SESSION['user_id']) || (int) $_SESSION['role_id'] !== 1) {
    redirect('../../public/login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../public/admin/schedules.php');
}

$scheduleId = (int) ($_POST['schedule_id'] ?? 0);
$appointmentDate = trim($_POST['appointmentDate'] ?? '');
$startTime = trim($_POST['startTime'] ?? '');
$endTime = trim($_POST['endTime'] ?? '');
$maxSlots = trim($_POST['maxSlots'] ?? '');

$_SESSION['old'] = [
    'appointmentDate' => $appointmentDate,
    'startTime' => $startTime,
    'endTime' => $endTime,
    'maxSlots' => $maxSlots,
];

function failUpdateSchedule(string $message, int $scheduleId): void
{
    setFlash('error', $message);
    redirect('../../public/admin/edit-schedule.php?schedule_id=' . $scheduleId);
}

if ($scheduleId <= 0) {
    setFlash('error', 'Invalid schedule.');
    redirect('../../public/admin/schedules.php');
}

if ($appointmentDate === '' || $startTime === '' || $endTime === '' || $maxSlots === '') {
    failUpdateSchedule('Please fill in all required fields.', $scheduleId);
}

if (!is_numeric($maxSlots) || (int) $maxSlots < 1) {
    failUpdateSchedule('Max slots must be at least 1.', $scheduleId);
}

if ($startTime >= $endTime) {
    failUpdateSchedule('End time must be later than start time.', $scheduleId);
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        SELECT 
            s.schedule_id,
            COUNT(a.appointment_id) AS consumed_slots
        FROM schedules s
        LEFT JOIN appointments a
            ON s.schedule_id = a.schedule_id
            AND a.status IN ('pending', 'approved', 'completed')
        WHERE s.schedule_id = :schedule_id
        GROUP BY s.schedule_id
        FOR UPDATE
    ");

    $stmt->execute([
        ':schedule_id' => $scheduleId
    ]);

    $schedule = $stmt->fetch();

    if (!$schedule) {
        throw new Exception('Schedule not found.');
    }

    $consumedSlots = (int) $schedule['consumed_slots'];

    if ((int) $maxSlots < $consumedSlots) {
        throw new Exception("Max slots cannot be lower than the consumed slots. Minimum allowed is {$consumedSlots}.");
    }

    $stmt = $pdo->prepare("
        UPDATE schedules
        SET 
            appointment_date = :appointment_date,
            start_time = :start_time,
            end_time = :end_time,
            max_slots = :max_slots
        WHERE schedule_id = :schedule_id
    ");

    $stmt->execute([
        ':appointment_date' => $appointmentDate,
        ':start_time' => $startTime,
        ':end_time' => $endTime,
        ':max_slots' => (int) $maxSlots,
        ':schedule_id' => $scheduleId
    ]);

    $pdo->commit();

    unset($_SESSION['old']);

    setFlash('success', 'Schedule updated successfully.');
    redirect('../../public/admin/schedules.php');

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    failUpdateSchedule($e->getMessage(), $scheduleId);
}