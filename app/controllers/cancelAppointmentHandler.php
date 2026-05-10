<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/redirect.php';
require_once __DIR__ . '/../helpers/flash.php';

if (!isset($_SESSION['user_id']) || (int) $_SESSION['role_id'] !== 2) {
    redirect('../../public/login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../public/student/my-appointments.php');
}

$userId = (int) $_SESSION['user_id'];
$appointmentId = (int) ($_POST['appointment_id'] ?? 0);

if ($appointmentId <= 0) {
    setFlash('error', 'Invalid appointment.');
    redirect('../../public/student/my-appointments.php');
}

try {
    $stmt = $pdo->prepare("
        UPDATE appointments
        SET status = 'cancelled'
        WHERE appointment_id = :appointment_id
        AND user_id = :user_id
        AND status IN ('pending', 'approved')
    ");

    $stmt->execute([
        ':appointment_id' => $appointmentId,
        ':user_id' => $userId
    ]);

    setFlash('success', 'Appointment cancelled successfully.');
    redirect('../../public/student/my-appointments.php');

} catch (Exception $e) {
    setFlash('error', 'Unable to cancel appointment.');
    redirect('../../public/student/my-appointments.php');
}