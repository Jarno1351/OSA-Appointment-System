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
$newStatus = $_POST['status'] ?? '';

$allowedStatuses = ['available', 'closed', 'cancelled', 'deleted'];

if ($scheduleId <= 0 || !in_array($newStatus, $allowedStatuses, true)) {
    setFlash('error', 'Invalid schedule status update.');
    redirect('../../public/admin/schedules.php');
}

try {
    $stmt = $pdo->prepare("
        SELECT schedule_id, status
        FROM schedules
        WHERE schedule_id = :schedule_id
        LIMIT 1
    ");

    $stmt->execute([
        ':schedule_id' => $scheduleId
    ]);

    $schedule = $stmt->fetch();

    if (!$schedule) {
        setFlash('error', 'Schedule not found.');
        redirect('../../public/admin/schedules.php');
    }

    $currentStatus = $schedule['status'];

    if ($currentStatus === 'deleted') {
        setFlash('error', 'This schedule is already deleted from the UI.');
        redirect('../../public/admin/schedules.php');
    }

    $isAllowed = false;

    if ($currentStatus === 'available' && in_array($newStatus, ['closed', 'cancelled'], true)) {
        $isAllowed = true;
    }

    if ($currentStatus === 'closed' && in_array($newStatus, ['available', 'cancelled', 'deleted'], true)) {
        $isAllowed = true;
    }

    if ($currentStatus === 'cancelled' && $newStatus === 'available') {
        $isAllowed = true;
    }

    if (!$isAllowed) {
        setFlash('error', 'Invalid schedule action. A schedule can only be deleted if it is closed first.');
        redirect('../../public/admin/schedules.php');
    }

    $stmt = $pdo->prepare("
        UPDATE schedules
        SET status = :status
        WHERE schedule_id = :schedule_id
    ");

    $stmt->execute([
        ':status' => $newStatus,
        ':schedule_id' => $scheduleId
    ]);

    if ($newStatus === 'deleted') {
        setFlash('success', 'Schedule deleted successfully. It remains stored in the database for logs.');
    } else {
        setFlash('success', 'Schedule status updated successfully.');
    }

    redirect('../../public/admin/schedules.php');

} catch (Exception $e) {
    setFlash('error', 'Unable to update schedule status. Please check if the database allows the selected status.');
    redirect('../../public/admin/schedules.php');
}