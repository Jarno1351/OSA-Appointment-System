<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$basePath = '/CLEARANCESYSTEM';

$currentPage = basename($_SERVER['PHP_SELF']);
$roleId = $_SESSION['role_id'] ?? null;
$username = $_SESSION['username'] ?? 'User';
$isLoggedIn = isset($_SESSION['user_id']);
$unreadNotifications = 0;

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('activeNavClass')) {
    function activeNavClass(array $pages, string $currentPage): string
    {
        return in_array($currentPage, $pages, true)
            ? 'bg-[#036800]/10 text-[#036800]'
            : 'text-black/70 hover:bg-[#ffc000]/20';
    }
}

if ((int) $roleId === 1) {
    $dashboardLink = $basePath . '/public/admin/dashboard.php';
    $scheduleLink = $basePath . '/public/admin/schedules.php';
    $appointmentsLink = $basePath . '/public/admin/appointments.php';

    $scheduleLabel = 'Schedules';
    $appointmentsLabel = 'Appointments';
} else {
    $dashboardLink = $basePath . '/public/student/dashboard.php';
    $scheduleLink = $basePath . '/public/student/schedules.php';
    $appointmentsLink = $basePath . '/public/student/my-appointments.php';
    $profileLink = $basePath . '/public/student/profile.php';
    $notificationsLink = $basePath . '/public/student/notifications.php';

    $scheduleLabel = 'Available Schedules';
    $appointmentsLabel = 'My Appointments';
}

if ($isLoggedIn && (int) $roleId === 2) {
    require_once __DIR__ . '/../../config/database.php';

    try {
        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM notifications
            WHERE user_id = :user_id
            AND is_read = 0
        ");

        $stmt->execute([
            ':user_id' => (int) $_SESSION['user_id']
        ]);

        $unreadNotifications = (int) $stmt->fetchColumn();
    } catch (Exception $e) {
        $unreadNotifications = 0;
    }
}

$logoutLink = $basePath . '/app/controllers/logoutHandler.php';
$loginLink = $basePath . '/public/login.php';
$registerLink = $basePath . '/public/register.php';
$logoPath = $basePath . '/public/assets/images/logo.png';

$scheduleActivePages = [
    'schedules.php',
    'create-schedule.php',
    'edit-schedule.php',
    'view-schedule.php'
];

$appointmentsActivePages = [
    'appointments.php',
    'my-appointments.php',
    'view-appointment.php'
];

?>

<nav class="bg-white shadow-sm border-b border-black/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center space-x-8">
                <a href="<?= e($basePath . '/public/index.php') ?>" class="flex items-center space-x-3">
                    <img 
                        src="<?= e($logoPath) ?>" 
                        alt="OSACAS Logo" 
                        class="h-10 w-10 object-contain"
                        onerror="this.style.display='none'"
                    >

                    <div class="flex flex-col">
                        <span class="font-semibold text-sm leading-tight text-[#036800]">
                            OSA CLEARANCE
                        </span>
                        <span class="font-semibold text-sm leading-tight text-[#036800]">
                            APPOINTMENT SYSTEM
                        </span>
                    </div>
                </a>

                <?php if ($isLoggedIn): ?>
                    <div class="hidden md:flex space-x-4">
                        <a
                            href="<?= e($dashboardLink) ?>"
                            class="flex items-center space-x-1 px-3 py-2 rounded-md transition-colors <?= activeNavClass(['dashboard.php'], $currentPage) ?>"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path 
                                    stroke-linecap="round" 
                                    stroke-linejoin="round" 
                                    stroke-width="2" 
                                    d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10"
                                />
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        <a
                            href="<?= e($scheduleLink) ?>"
                            class="flex items-center space-x-1 px-3 py-2 rounded-md transition-colors <?= activeNavClass($scheduleActivePages, $currentPage) ?>"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path 
                                    stroke-linecap="round" 
                                    stroke-linejoin="round" 
                                    stroke-width="2" 
                                    d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"
                                />
                            </svg>
                            <span><?= e($scheduleLabel) ?></span>
                        </a>

                        <a
                            href="<?= e($appointmentsLink) ?>"
                            class="flex items-center space-x-1 px-3 py-2 rounded-md transition-colors <?= activeNavClass($appointmentsActivePages, $currentPage) ?>"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path 
                                    stroke-linecap="round" 
                                    stroke-linejoin="round" 
                                    stroke-width="2" 
                                    d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 012-2z"
                                />
                            </svg>
                            <span><?= e($appointmentsLabel) ?></span>
                        </a>

                        <?php if ((int) $roleId === 2): ?>
                            <a
                                href="<?= e($notificationsLink) ?>"
                                class="relative flex items-center space-x-1 px-3 py-2 rounded-md transition-colors <?= activeNavClass(['notifications.php'], $currentPage) ?>"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path 
                                        stroke-linecap="round" 
                                        stroke-linejoin="round" 
                                        stroke-width="2" 
                                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 01-6 0m6 0H9"
                                    />
                                </svg>

                                <span>Notifications</span>

                                <?php if ($unreadNotifications > 0): ?>
                                    <span class="ml-1 inline-flex min-w-5 h-5 items-center justify-center rounded-full bg-red-600 px-1.5 text-xs font-bold text-white">
                                        <?= e($unreadNotifications > 99 ? '99+' : $unreadNotifications) ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="flex items-center space-x-4">
                <?php if ($isLoggedIn): ?>

                    <?php if ((int) $roleId === 2): ?>
                        <a
                            href="<?= e($profileLink) ?>"
                            class="hidden sm:flex items-center space-x-2 px-3 py-2 rounded-md text-black/70 hover:text-[#036800] hover:bg-[#036800]/10 transition-colors"
                            title="View Profile"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path 
                                    stroke-linecap="round" 
                                    stroke-linejoin="round" 
                                    stroke-width="2" 
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                />
                            </svg>
                            <span><?= e($username) ?></span>
                        </a>
                    <?php elseif ((int) $roleId === 1): ?>
                        <div class="hidden sm:flex items-center space-x-2 px-3 py-2 rounded-md text-black/70">
                            <svg class="w-4 h-4 text-[#036800]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path 
                                    stroke-linecap="round" 
                                    stroke-linejoin="round" 
                                    stroke-width="2" 
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                />
                            </svg>

                            <span><?= e($username) ?></span>

                            <span class="ml-1 rounded-full bg-[#036800]/10 px-2 py-0.5 text-xs font-medium text-[#036800]">
                                Admin
                            </span>
                        </div>
                    <?php endif; ?>

                    <a
                        href="<?= e($logoutLink) ?>"
                        class="flex items-center space-x-1 px-4 py-2 text-black/70 hover:text-black hover:bg-[#ffc000]/20 rounded-md transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                stroke-width="2" 
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"
                            />
                        </svg>
                        <span>Logout</span>
                    </a>
                <?php else: ?>
                    <a
                        href="<?= e($loginLink) ?>"
                        class="px-4 py-2 text-black/70 hover:text-black transition-colors"
                    >
                        Login
                    </a>

                    <a
                        href="<?= e($registerLink) ?>"
                        class="px-4 py-2 bg-[#036800] text-white rounded-md hover:bg-[#025600] transition-colors"
                    >
                        Sign Up
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if ($isLoggedIn): ?>
        <div class="md:hidden border-t border-black/10 px-4 py-3 flex gap-2 overflow-x-auto">
            <a 
                href="<?= e($dashboardLink) ?>" 
                class="whitespace-nowrap px-3 py-2 rounded-md text-sm <?= activeNavClass(['dashboard.php'], $currentPage) ?>"
            >
                Dashboard
            </a>

            <a 
                href="<?= e($scheduleLink) ?>" 
                class="whitespace-nowrap px-3 py-2 rounded-md text-sm <?= activeNavClass($scheduleActivePages, $currentPage) ?>"
            >
                <?= e($scheduleLabel) ?>
            </a>

            <a 
                href="<?= e($appointmentsLink) ?>" 
                class="whitespace-nowrap px-3 py-2 rounded-md text-sm <?= activeNavClass($appointmentsActivePages, $currentPage) ?>"
            >
                <?= e($appointmentsLabel) ?>
            </a>

            <?php if ((int) $roleId === 2): ?>
                <a 
                    href="<?= e($notificationsLink) ?>" 
                    class="whitespace-nowrap px-3 py-2 rounded-md text-sm <?= activeNavClass(['notifications.php'], $currentPage) ?>"
                >
                    Notifications

                    <?php if ($unreadNotifications > 0): ?>
                        <span class="ml-1 inline-flex min-w-5 h-5 items-center justify-center rounded-full bg-red-600 px-1.5 text-xs font-bold text-white">
                            <?= e($unreadNotifications > 99 ? '99+' : $unreadNotifications) ?>
                        </span>
                    <?php endif; ?>
                </a>

                <a 
                    href="<?= e($profileLink) ?>" 
                    class="whitespace-nowrap px-3 py-2 rounded-md text-sm <?= activeNavClass(['profile.php'], $currentPage) ?>"
                >
                    Profile
                </a>
            <?php elseif ((int) $roleId === 1): ?>
                <span class="whitespace-nowrap px-3 py-2 rounded-md text-sm bg-[#036800]/10 text-[#036800]">
                    Admin
                </span>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</nav>