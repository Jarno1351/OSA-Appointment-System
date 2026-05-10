<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/flash.php';

$userId = (int) ($_SESSION['user_id'] ?? 0);

$success = getFlash('success');
$error = getFlash('error');

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            notification_id,
            message,
            is_read,
            created_at
        FROM notifications
        WHERE user_id = :user_id
        ORDER BY created_at DESC
    ");

    $stmt->execute([
        ':user_id' => $userId
    ]);

    $notifications = $stmt->fetchAll();

    $unreadCountStmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM notifications
        WHERE user_id = :user_id
        AND is_read = 0
    ");

    $unreadCountStmt->execute([
        ':user_id' => $userId
    ]);

    $unreadCount = (int) $unreadCountStmt->fetchColumn();

} catch (Exception $e) {
    $notifications = [];
    $unreadCount = 0;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notifications</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-100">
    <?php require_once __DIR__ . '/../layouts/top-navbar.php'; ?>

    <main class="max-w-5xl mx-auto px-4 py-10">
        <section class="mb-8">
            <p class="text-sm font-medium text-[#036800]">Student Panel</p>

            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Notifications</h1>
                    <p class="text-gray-600 mt-1">
                        View updates about your appointment requests.
                    </p>
                </div>

                <?php if ($unreadCount > 0): ?>
                    <form method="POST" action="../../app/controllers/markNotificationReadHandler.php">
                        <button
                            type="submit"
                            class="rounded-md bg-[#036800] px-4 py-2 text-white hover:bg-[#025600] transition-colors"
                        >
                            Mark all as read
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </section>

        <?php if (!empty($success)): ?>
            <div class="mb-6 rounded-md border border-green-500 bg-green-50 p-4 text-green-700">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="mb-6 rounded-md border border-red-500 bg-red-50 p-4 text-red-700">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <section class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">
                    Notification List
                </h2>

                <?php if ($unreadCount > 0): ?>
                    <span class="rounded-full bg-red-100 px-3 py-1 text-sm font-medium text-red-700">
                        <?= e($unreadCount) ?> unread
                    </span>
                <?php else: ?>
                    <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-700">
                        All read
                    </span>
                <?php endif; ?>
            </div>

            <div class="divide-y divide-gray-200">
                <?php if (empty($notifications)): ?>
                    <div class="p-8 text-center">
                        <h3 class="text-lg font-semibold text-gray-900">
                            No notifications yet
                        </h3>

                        <p class="text-gray-500 mt-2">
                            Appointment updates will appear here.
                        </p>
                    </div>
                <?php else: ?>
                    <?php foreach ($notifications as $notification): ?>
                        <div class="p-6 <?= (int) $notification['is_read'] === 0 ? 'bg-[#ffc000]/10' : 'bg-white' ?>">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-gray-900">
                                        <?= e($notification['message']) ?>
                                    </p>

                                    <p class="text-sm text-gray-500 mt-2">
                                        <?= e(date('F j, Y h:i A', strtotime($notification['created_at']))) ?>
                                    </p>
                                </div>

                                <?php if ((int) $notification['is_read'] === 0): ?>
                                    <span class="shrink-0 rounded-full bg-red-600 px-2 py-1 text-xs font-medium text-white">
                                        New
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>