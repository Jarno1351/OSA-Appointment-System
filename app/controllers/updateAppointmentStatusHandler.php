<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/redirect.php';
require_once __DIR__ . '/../helpers/flash.php';

if (!isset($_SESSION['user_id']) || (int) $_SESSION['role_id'] !== 1) {
    redirect('../../public/login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../public/admin/appointments.php');
}

$appointmentId = (int) ($_POST['appointment_id'] ?? 0);
$status = trim($_POST['status'] ?? '');

$allowedStatuses = ['approved', 'completed', 'cancelled'];

if ($appointmentId <= 0 || !in_array($status, $allowedStatuses, true)) {
    setFlash('error', 'Invalid appointment status update.');
    redirect('../../public/admin/appointments.php');
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        SELECT 
            a.appointment_id,
            a.user_id,
            a.status AS current_status,
            s.appointment_date,
            s.start_time,
            s.end_time
        FROM appointments a
        JOIN schedules s ON a.schedule_id = s.schedule_id
        WHERE a.appointment_id = :appointment_id
        FOR UPDATE
    ");

    $stmt->execute([
        ':appointment_id' => $appointmentId
    ]);

    $appointment = $stmt->fetch();

    if (!$appointment) {
        throw new Exception('Appointment not found.');
    }

    $currentStatus = $appointment['current_status'];

    $validTransition = false;

    if ($currentStatus === 'pending' && in_array($status, ['approved', 'cancelled'], true)) {
        $validTransition = true;
    }

    if ($currentStatus === 'approved' && in_array($status, ['completed', 'cancelled'], true)) {
        $validTransition = true;
    }

    if (!$validTransition) {
        throw new Exception('Invalid status transition.');
    }

    $stmt = $pdo->prepare("
        UPDATE appointments
        SET status = :status
        WHERE appointment_id = :appointment_id
    ");

    $stmt->execute([
        ':status' => $status,
        ':appointment_id' => $appointmentId
    ]);

    $appointmentDate = date('F j, Y', strtotime($appointment['appointment_date']));
    $startTime = date('h:i A', strtotime($appointment['start_time']));
    $endTime = date('h:i A', strtotime($appointment['end_time']));

    $message = match ($status) {
        'approved' => "Your appointment on {$appointmentDate} from {$startTime} to {$endTime} has been approved.",
        'completed' => "Your appointment on {$appointmentDate} from {$startTime} to {$endTime} has been marked as completed.",
        'cancelled' => "Your appointment on {$appointmentDate} from {$startTime} to {$endTime} has been cancelled by the admin.",
        default => "Your appointment status has been updated."
    };

    $stmt = $pdo->prepare("
        INSERT INTO notifications 
            (user_id, message, is_read)
        VALUES 
            (:user_id, :message, 0)
    ");

    $stmt->execute([
        ':user_id' => (int) $appointment['user_id'],
        ':message' => $message
    ]);

    $pdo->commit();

    setFlash('success', 'Appointment status updated successfully.');

    redirect('../../public/admin/view-appointment.php?appointment_id=' . $appointmentId);

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    setFlash('error', $e->getMessage());
    redirect('../../public/admin/view-appointment.php?appointment_id=' . $appointmentId);
}