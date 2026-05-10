<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/flash.php';

$userId = (int) $_SESSION['user_id'];

$success = getFlash('success');
$error = getFlash('error');

try {
    $pendingAppointments = 0;
    $approvedAppointments = 0;
    $completedAppointments = 0;
    $cancelledAppointments = 0;

    $stmt = $pdo->prepare("
        SELECT status, COUNT(*) AS total
        FROM appointments
        WHERE user_id = :user_id
        GROUP BY status
    ");

    $stmt->execute([
        ':user_id' => $userId
    ]);

    foreach ($stmt->fetchAll() as $row) {
        if ($row['status'] === 'pending') {
            $pendingAppointments = (int) $row['total'];
        }

        if ($row['status'] === 'approved') {
            $approvedAppointments = (int) $row['total'];
        }

        if ($row['status'] === 'completed') {
            $completedAppointments = (int) $row['total'];
        }

        if ($row['status'] === 'cancelled') {
            $cancelledAppointments = (int) $row['total'];
        }
    }

    $stmt = $pdo->prepare("
        SELECT 
            a.appointment_id,
            a.purpose,
            a.status,
            s.appointment_date,
            s.start_time,
            s.end_time
        FROM appointments a
        JOIN schedules s ON a.schedule_id = s.schedule_id
        WHERE a.user_id = :user_id
        ORDER BY s.appointment_date DESC, s.start_time DESC
        LIMIT 5
    ");

    $stmt->execute([
        ':user_id' => $userId
    ]);

    $recentAppointments = $stmt->fetchAll();

    $availableSchedules = (int) $pdo->query("
        SELECT COUNT(*)
        FROM (
            SELECT 
                s.schedule_id,
                s.max_slots,
                s.status,
                COUNT(a.appointment_id) AS booked_slots
            FROM schedules s
            LEFT JOIN appointments a
                ON s.schedule_id = a.schedule_id
                AND a.status IN ('pending', 'approved', 'completed')
            WHERE s.appointment_date >= CURDATE()
            AND s.status = 'available'
            GROUP BY s.schedule_id, s.max_slots, s.status
            HAVING (s.max_slots - COUNT(a.appointment_id)) > 0
        ) available
    ")->fetchColumn();

} catch (Exception $e) {
    $pendingAppointments = 0;
    $approvedAppointments = 0;
    $completedAppointments = 0;
    $cancelledAppointments = 0;
    $availableSchedules = 0;
    $recentAppointments = [];
    $error = 'Unable to load dashboard data.';
}

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('badgeClass')) {
    function badgeClass($status): string
    {
        return match ($status) {
            'pending' => 'bg-amber-100 text-amber-700 ring-1 ring-amber-200',
            'approved' => 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200',
            'completed' => 'bg-blue-100 text-blue-700 ring-1 ring-blue-200',
            'cancelled' => 'bg-red-100 text-red-700 ring-1 ring-red-200',
            default => 'bg-gray-100 text-gray-700 ring-1 ring-gray-200'
        };
    }
}

if (!function_exists('formatDateValue')) {
    function formatDateValue($date): string
    {
        if (empty($date)) {
            return 'N/A';
        }

        return date('M j, Y', strtotime($date));
    }
}

if (!function_exists('formatTimeValue')) {
    function formatTimeValue($time): string
    {
        if (empty($time)) {
            return 'N/A';
        }

        return date('h:i A', strtotime($time));
    }
}

$totalAppointments = $pendingAppointments + $approvedAppointments + $completedAppointments + $cancelledAppointments;
$studentName = $_SESSION['username'] ?? 'Student';

$stats = [
    [
        'label' => 'Available Schedules',
        'value' => $availableSchedules,
        'description' => 'Open slots you can book',
        'iconBg' => 'bg-[#036800]/10',
        'iconColor' => 'text-[#036800]',
        'valueColor' => 'text-[#036800]',
        'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />'
    ],
    [
        'label' => 'Pending',
        'value' => $pendingAppointments,
        'description' => 'Waiting for approval',
        'iconBg' => 'bg-amber-100',
        'iconColor' => 'text-amber-600',
        'valueColor' => 'text-amber-600',
        'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />'
    ],
    [
        'label' => 'Approved',
        'value' => $approvedAppointments,
        'description' => 'Accepted by OSA',
        'iconBg' => 'bg-emerald-100',
        'iconColor' => 'text-emerald-600',
        'valueColor' => 'text-emerald-600',
        'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'
    ],
    [
        'label' => 'Completed',
        'value' => $completedAppointments,
        'description' => 'Finished appointments',
        'iconBg' => 'bg-blue-100',
        'iconColor' => 'text-blue-600',
        'valueColor' => 'text-blue-600',
        'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />'
    ],
    [
        'label' => 'Cancelled',
        'value' => $cancelledAppointments,
        'description' => 'Cancelled requests',
        'iconBg' => 'bg-red-100',
        'iconColor' => 'text-red-600',
        'valueColor' => 'text-red-600',
        'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />'
    ],
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-50">
    <?php require_once __DIR__ . '/../layouts/top-navbar.php'; ?>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Header -->
        <section class="relative overflow-hidden rounded-3xl bg-[#036800] shadow-sm mb-8">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-[#ffc000]"></div>
                <div class="absolute -bottom-24 -left-16 h-72 w-72 rounded-full bg-white"></div>
            </div>

            <div class="relative px-6 py-8 sm:px-8 lg:px-10">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-3xl">
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-sm font-medium text-white ring-1 ring-white/20">
                            <span class="h-2 w-2 rounded-full bg-[#ffc000]"></span>
                            Student Portal
                        </div>

                        <h1 class="mt-4 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                            Welcome back, <?= e($studentName) ?>
                        </h1>

                        <p class="mt-3 max-w-2xl text-base leading-7 text-white/85">
                            Book your OSA clearance appointment, monitor your request status, and stay updated through notifications.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
                        <a 
                            href="schedules.php" 
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#ffc000] px-5 py-3 text-sm font-semibold text-black shadow-sm transition hover:bg-[#e6ad00]"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                            </svg>
                            Book Appointment
                        </a>

                        <a 
                            href="my-appointments.php" 
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 px-5 py-3 text-sm font-semibold text-white ring-1 ring-white/25 transition hover:bg-white/15"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 012-2z" />
                            </svg>
                            My Appointments
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Flash Messages -->
        <?php if (!empty($success)): ?>
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 shadow-sm">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-sm font-medium"><?= e($success) ?></p>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800 shadow-sm">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
                <p class="text-sm font-medium"><?= e($error) ?></p>
            </div>
        <?php endif; ?>

        <!-- Stats -->
        <section class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-5 mb-8">
            <?php foreach ($stats as $stat): ?>
                <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                <?= e($stat['label']) ?>
                            </p>

                            <h2 class="mt-2 text-3xl font-bold tracking-tight <?= e($stat['valueColor']) ?>">
                                <?= e($stat['value']) ?>
                            </h2>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl <?= e($stat['iconBg']) ?>">
                            <svg class="h-6 w-6 <?= e($stat['iconColor']) ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <?= $stat['svg'] ?>
                            </svg>
                        </div>
                    </div>

                    <p class="mt-4 text-sm text-slate-500">
                        <?= e($stat['description']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </section>

        <!-- Main Content -->
        <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Recent Appointments -->
            <div class="lg:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">
                            Recent Appointments
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Your latest clearance appointment requests.
                        </p>
                    </div>

                    <a 
                        href="my-appointments.php" 
                        class="inline-flex items-center gap-1 text-sm font-semibold text-[#036800] hover:underline"
                    >
                        View all
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <?php if (empty($recentAppointments)): ?>
                    <div class="px-6 py-14 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100">
                            <svg class="h-8 w-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 012-2z" />
                            </svg>
                        </div>

                        <h3 class="mt-4 text-base font-semibold text-slate-900">
                            No appointments yet
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            Once you book an appointment, your recent requests will appear here.
                        </p>

                        <a 
                            href="schedules.php" 
                            class="mt-5 inline-flex items-center justify-center rounded-xl bg-[#036800] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#025600]"
                        >
                            Book your first appointment
                        </a>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Date</th>
                                    <th class="px-6 py-4 font-semibold">Time</th>
                                    <th class="px-6 py-4 font-semibold">Purpose</th>
                                    <th class="px-6 py-4 font-semibold">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($recentAppointments as $appointment): ?>
                                    <tr class="transition hover:bg-slate-50">
                                        <td class="px-6 py-4 font-medium text-slate-900">
                                            <?= e(formatDateValue($appointment['appointment_date'])) ?>
                                        </td>

                                        <td class="px-6 py-4 text-slate-600">
                                            <?= e(formatTimeValue($appointment['start_time'])) ?>
                                            -
                                            <?= e(formatTimeValue($appointment['end_time'])) ?>
                                        </td>

                                        <td class="max-w-xs px-6 py-4 text-slate-600">
                                            <span class="line-clamp-1">
                                                <?= e($appointment['purpose']) ?>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold <?= badgeClass($appointment['status']) ?>">
                                                <?= e(ucfirst($appointment['status'])) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Side Panel -->
            <aside class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Quick Actions
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Common tasks for your clearance appointment.
                    </p>

                    <div class="mt-5 space-y-3">
                        <a 
                            href="schedules.php" 
                            class="group flex items-start gap-4 rounded-2xl border border-slate-200 p-4 transition hover:border-[#036800]/30 hover:bg-[#036800]/5"
                        >
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#036800]/10 text-[#036800]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                                </svg>
                            </div>

                            <div>
                                <p class="font-semibold text-slate-900">
                                    Book Appointment
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Choose an available OSA clearance schedule.
                                </p>
                            </div>
                        </a>

                        <a 
                            href="my-appointments.php" 
                            class="group flex items-start gap-4 rounded-2xl border border-slate-200 p-4 transition hover:border-[#036800]/30 hover:bg-[#036800]/5"
                        >
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#ffc000]/20 text-[#036800]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 012-2z" />
                                </svg>
                            </div>

                            <div>
                                <p class="font-semibold text-slate-900">
                                    Track Appointment
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    View your approval and completion status.
                                </p>
                            </div>
                        </a>

                        <a 
                            href="notifications.php" 
                            class="group flex items-start gap-4 rounded-2xl border border-slate-200 p-4 transition hover:border-[#036800]/30 hover:bg-[#036800]/5"
                        >
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 01-6 0m6 0H9" />
                                </svg>
                            </div>

                            <div>
                                <p class="font-semibold text-slate-900">
                                    View Notifications
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Check updates from the OSA admin.
                                </p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-[#ffc000]/40 bg-[#ffc000]/10 shadow-sm">
                    <div class="p-6">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#ffc000] text-black">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 1010 10A10 10 0 0012 2z" />
                                </svg>
                            </div>

                            <h2 class="text-lg font-semibold text-slate-900">
                                Appointment Reminder
                            </h2>
                        </div>

                        <p class="mt-4 text-sm leading-6 text-slate-700">
                            Pending, approved, and completed appointments consume a schedule slot. Cancel your booking only when you no longer plan to attend.
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Total Appointments
                    </p>

                    <div class="mt-3 flex items-end justify-between">
                        <p class="text-4xl font-bold tracking-tight text-slate-900">
                            <?= e($totalAppointments) ?>
                        </p>

                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                            All time
                        </span>
                    </div>
                </div>
            </aside>
        </section>
    </main>
</body>
</html>