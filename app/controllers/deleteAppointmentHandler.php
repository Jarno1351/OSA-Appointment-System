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
    setFlash('error', 'Invalid appointment selected.');
    redirect('../../public/student/my-appointments.php');
}

try {
    /*
        Students can only delete their own pending or approved appointments.

        pending = request not yet accepted
        approved = accepted but not yet completed
        completed = should NOT be deleted
        cancelled = usually already removed by this handler
    */
    $stmt = $pdo->prepare("
        DELETE FROM appointments
        WHERE appointment_id = :appointment_id
        AND user_id = :user_id
        AND status IN ('pending', 'approved')
    ");

    $stmt->execute([
        ':appointment_id' => $appointmentId,
        ':user_id' => $userId
    ]);

    if ($stmt->rowCount() < 1) {
        setFlash('error', 'Unable to delete appointment. It may already be completed or does not belong to your account.');
        redirect('../../public/student/my-appointments.php');
    }

    setFlash('success', 'Appointment deleted successfully.');
    redirect('../../public/student/my-appointments.php');

} catch (Exception $e) {
    setFlash('error', 'Unable to delete appointment.');
    redirect('../../public/student/my-appointments.php');
}