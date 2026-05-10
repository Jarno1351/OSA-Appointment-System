<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/redirect.php';
require_once __DIR__ . '/../helpers/flash.php';

if (!isset($_SESSION['user_id']) || (int) $_SESSION['role_id'] !== 1) {
    redirect('../../public/login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../public/admin/create-schedule.php');
}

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

function failSchedule(string $message): void
{
    setFlash('error', $message);
    redirect('../../public/admin/create-schedule.php');
}

if ($appointmentDate === '' || $startTime === '' || $endTime === '' || $maxSlots === '') {
    failSchedule('Please fill in all required fields.');
}

if (!is_numeric($maxSlots) || (int) $maxSlots < 1) {
    failSchedule('Available slots must be at least 1.');
}

$today = date('Y-m-d');

if ($appointmentDate < $today) {
    failSchedule('Appointment date cannot be in the past.');
}

if ($startTime >= $endTime) {
    failSchedule('End time must be later than start time.');
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO schedules (
            appointment_date,
            start_time,
            end_time,
            max_slots
        )
        VALUES (
            :appointment_date,
            :start_time,
            :end_time,
            :max_slots
        )
    ");

    $stmt->execute([
        ':appointment_date' => $appointmentDate,
        ':start_time' => $startTime,
        ':end_time' => $endTime,
        ':max_slots' => (int) $maxSlots
    ]);

    unset($_SESSION['old']);

    setFlash('success', 'Schedule created successfully.');
    redirect('../../public/admin/create-schedule.php');

} catch (Exception $e) {
    failSchedule('Something went wrong while creating the schedule.');
}