<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/redirect.php';
require_once __DIR__ . '/../helpers/flash.php';

if (!isset($_SESSION['user_id']) || (int) $_SESSION['role_id'] !== 2) {
    redirect('../../public/login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../public/student/schedules.php');
}

$userId = (int) $_SESSION['user_id'];
$scheduleId = (int) ($_POST['schedule_id'] ?? 0);
$purposeType = trim($_POST['purposeType'] ?? '');
$otherPurpose = trim($_POST['otherPurpose'] ?? '');

$allowedPurposeTypes = ['Clearance Approval', 'Others'];

if (!in_array($purposeType, $allowedPurposeTypes, true)) {
    setFlash('error', 'Please select a valid appointment purpose.');
    redirect('../../public/student/schedules.php');
}

if ($purposeType === 'Others') {
    if ($otherPurpose === '') {
        setFlash('error', 'Please specify your purpose.');
        redirect('../../public/student/schedules.php');
    }

    $purpose = $otherPurpose;
} else {
    $purpose = $purposeType;
}

if ($scheduleId <= 0) {
    setFlash('error', 'Invalid schedule selected.');
    redirect('../../public/student/schedules.php');
}



try {
    $pdo->beginTransaction();

    /**
     * Lock the schedule row first.
     * This prevents two students from booking the last slot at the same time.
     */
    $stmt = $pdo->prepare("
        SELECT 
            schedule_id,
            appointment_date,
            start_time,
            end_time,
            max_slots,
            status
        FROM schedules
        WHERE schedule_id = :schedule_id
        FOR UPDATE
    ");

    $stmt->execute([
        ':schedule_id' => $scheduleId
    ]);

    $schedule = $stmt->fetch();

    if (!$schedule) {
        throw new Exception('Schedule not found.');
    }

    if ($schedule['status'] !== 'available') {
        throw new Exception('This schedule is no longer available for booking.');
    }

    if ($schedule['appointment_date'] < date('Y-m-d')) {
        throw new Exception('You cannot book a past schedule.');
    }

    /**
     * Count consumed slots.
     * pending + approved + completed consume slots.
     * cancelled does not consume a slot.
     */
    $stmt = $pdo->prepare("
        SELECT COUNT(*) AS booked_slots
        FROM appointments
        WHERE schedule_id = :schedule_id
        AND status IN ('pending', 'approved', 'completed')
    ");

    $stmt->execute([
        ':schedule_id' => $scheduleId
    ]);

    $bookedSlots = (int) $stmt->fetchColumn();

    if ($bookedSlots >= (int) $schedule['max_slots']) {
        throw new Exception('This schedule is already full.');
    }

    /**
     * Prevent the same student from booking the same schedule twice
     * if their appointment is still active.
     */
    $stmt = $pdo->prepare("
        SELECT COUNT(*) AS existing_booking
        FROM appointments
        WHERE user_id = :user_id
        AND schedule_id = :schedule_id
        AND status IN ('pending', 'approved', 'completed')
    ");

    $stmt->execute([
        ':user_id' => $userId,
        ':schedule_id' => $scheduleId
    ]);

    $existingBooking = (int) $stmt->fetchColumn();

    if ($existingBooking > 0) {
        throw new Exception('You already have an appointment for this schedule.');
    }

    /**
     * Insert appointment as pending.
     * Admin will approve it later.
     */
    $stmt = $pdo->prepare("
        INSERT INTO appointments 
            (user_id, schedule_id, purpose, status)
        VALUES 
            (:user_id, :schedule_id, :purpose, 'pending')
    ");

    $stmt->execute([
        ':user_id' => $userId,
        ':schedule_id' => $scheduleId,
        ':purpose' => $purpose
    ]);

    $pdo->commit();

    setFlash('success', 'Appointment booked successfully. Please wait for admin approval.');
    redirect('../../public/student/my-appointments.php');

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    setFlash('error', $e->getMessage());
    redirect('../../public/student/schedules.php');
}