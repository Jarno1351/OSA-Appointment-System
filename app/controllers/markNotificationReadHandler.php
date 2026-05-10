<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/redirect.php';
require_once __DIR__ . '/../helpers/flash.php';

if (!isset($_SESSION['user_id']) || (int) $_SESSION['role_id'] !== 2) {
    redirect('../../public/login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../public/student/notifications.php');
}

$userId = (int) $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("
        UPDATE notifications
        SET is_read = 1
        WHERE user_id = :user_id
    ");

    $stmt->execute([
        ':user_id' => $userId
    ]);

    setFlash('success', 'Notifications marked as read.');
    redirect('../../public/student/notifications.php');

} catch (Exception $e) {
    setFlash('error', 'Unable to update notifications.');
    redirect('../../public/student/notifications.php');
}