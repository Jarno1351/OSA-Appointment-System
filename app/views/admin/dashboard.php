<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/flash.php';

$success = getFlash('success');
$error = getFlash('error');

try {
    $totalSchedules = (int) $pdo->query("SELECT COUNT(*) FROM schedules")->fetchColumn();

    $pendingAppointments = (int) $pdo->query("
        SELECT COUNT(*) FROM appointments WHERE status = 'pending'
    ")->fetchColumn();

    $approvedAppointments = (int) $pdo->query("
        SELECT COUNT(*) FROM appointments WHERE status = 'approved'
    ")->fetchColumn();

    $completedAppointments = (int) $pdo->query("
        SELECT COUNT(*) FROM appointments WHERE status = 'completed'
    ")->fetchColumn();

    $todayAppointments = (int) $pdo->query("
        SELECT COUNT(*)
        FROM appointments a
        JOIN schedules s ON a.schedule_id = s.schedule_id
        WHERE s.appointment_date = CURDATE()
        AND a.status IN ('pending', 'approved')
    ")->fetchColumn();

    $stmt = $pdo->query("
        SELECT 
            a.appointment_id,
            a.status,
            a.created_at,
            s.appointment_date,
            s.start_time,
            s.end_time,
            sp.first_name,
            sp.last_name,
            sp.student_number,
            sp.course
        FROM appointments a
        JOIN schedules s ON a.schedule_id = s.schedule_id
        JOIN student_profiles sp ON a.user_id = sp.user_id
        ORDER BY a.created_at DESC
        LIMIT 5
    ");

    $recentAppointments = $stmt->fetchAll();

} catch (Exception $e) {
    $totalSchedules = 0;
    $pendingAppointments = 0;
    $approvedAppointments = 0;
    $completedAppointments = 0;
    $todayAppointments = 0;
    $recentAppointments = [];
    $error = 'Unable to load dashboard data.';
}

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('displayValue')) {
    function displayValue($value, string $fallback = 'N/A'): string
    {
        if ($value === null || $value === '') {
            return $fallback;
        }

        return (string) $value;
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

$adminName = $_SESSION['username'] ?? 'Admin';
$totalActiveAppointments = $pendingAppointments + $approvedAppointments;

$stats = [
    [
        'label' => 'Total Schedules',
        'value' => $totalSchedules,
        'description' => 'Created OSA schedule slots',
        'iconBg' => 'bg-[#036800]/10',
        'iconColor' => 'text-[#036800]',
        'valueColor' => 'text-[#036800]',
        'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />'
    ],
    [
        'label' => 'Pending',
        'value' => $pendingAppointments,
        'description' => 'Requests waiting review',
        'iconBg' => 'bg-amber-100',
        'iconColor' => 'text-amber-600',
        'valueColor' => 'text-amber-600',
        'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />'
    ],
    [
        'label' => 'Approved',
        'value' => $approvedAppointments,
        'description' => 'Accepted appointments',
        'iconBg' => 'bg-emerald-100',
        'iconColor' => 'text-emerald-600',
        'valueColor' => 'text-emerald-600',
        'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'
    ],
    [
        'label' => 'Completed',
        'value' => $completedAppointments,
        'description' => 'Finished clearance visits',
        'iconBg' => 'bg-blue-100',
        'iconColor' => 'text-blue-600',
        'valueColor' => 'text-blue-600',
        'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />'
    ],
    [
        'label' => 'Today',
        'value' => $todayAppointments,
        'description' => 'Pending or approved today',
        'iconBg' => 'bg-slate-100',
        'iconColor' => 'text-slate-700',
        'valueColor' => 'text-slate-900',
        'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />'
    ],
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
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
                            Admin Panel
                        </div>

                        <h1 class="mt-4 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                            Welcome back, <?= e($adminName) ?>
                        </h1>

                        <p class="mt-3 max-w-2xl text-base leading-7 text-white/85">
                            Manage OSA clearance schedules, review student appointment requests, and monitor daily appointment activity.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
                        <a 
                            href="create-schedule.php" 
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#ffc000] px-5 py-3 text-sm font-semibold text-black shadow-sm transition hover:bg-[#e6ad00]"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Create Schedule
                        </a>

                        <a 
                            href="appointments.php" 
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 px-5 py-3 text-sm font-semibold text-white ring-1 ring-white/25 transition hover:bg-white/15"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 012-2z" />
                            </svg>
                            Review Appointments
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
                            Latest student appointment requests.
                        </p>
                    </div>

                    <a 
                        href="appointments.php" 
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
                            No recent appointments yet
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            Student appointment requests will appear here once they are submitted.
                        </p>

                        <a 
                            href="create-schedule.php" 
                            class="mt-5 inline-flex items-center justify-center rounded-xl bg-[#036800] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#025600]"
                        >
                            Create a schedule
                        </a>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Student</th>
                                    <th class="px-6 py-4 font-semibold">Schedule</th>
                                    <th class="px-6 py-4 font-semibold">Status</th>
                                    <th class="px-6 py-4 font-semibold text-right">Action</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($recentAppointments as $appointment): ?>
                                    <?php
                                        $studentName = trim(
                                            displayValue($appointment['first_name'], '') . ' ' .
                                            displayValue($appointment['last_name'], '')
                                        );

                                        if ($studentName === '') {
                                            $studentName = 'Unnamed Student';
                                        }
                                    ?>

                                    <tr class="transition hover:bg-slate-50">
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-slate-900">
                                                <?= e($studentName) ?>
                                            </div>

                                            <div class="mt-1 text-xs text-slate-500">
                                                <?= e(displayValue($appointment['student_number'])) ?>
                                                ·
                                                <?= e(displayValue($appointment['course'])) ?>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="font-medium text-slate-900">
                                                <?= e(formatDateValue($appointment['appointment_date'])) ?>
                                            </div>

                                            <div class="mt-1 text-xs text-slate-500">
                                                <?= e(formatTimeValue($appointment['start_time'])) ?>
                                                -
                                                <?= e(formatTimeValue($appointment['end_time'])) ?>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold <?= badgeClass($appointment['status']) ?>">
                                                <?= e(ucfirst(displayValue($appointment['status'], 'unknown'))) ?>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            <a 
                                                href="view-appointment.php?appointment_id=<?= e($appointment['appointment_id']) ?>"
                                                class="text-sm font-semibold text-[#036800] hover:underline"
                                            >
                                                View
                                            </a>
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
                        Common administrative tasks.
                    </p>

                    <div class="mt-5 space-y-3">
                        <a 
                            href="create-schedule.php" 
                            class="group flex items-start gap-4 rounded-2xl border border-slate-200 p-4 transition hover:border-[#036800]/30 hover:bg-[#036800]/5"
                        >
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#036800]/10 text-[#036800]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>

                            <div>
                                <p class="font-semibold text-slate-900">
                                    Create Schedule
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Add new available clearance slots.
                                </p>
                            </div>
                        </a>

                        <a 
                            href="schedules.php" 
                            class="group flex items-start gap-4 rounded-2xl border border-slate-200 p-4 transition hover:border-[#036800]/30 hover:bg-[#036800]/5"
                        >
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#ffc000]/20 text-[#036800]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                                </svg>
                            </div>

                            <div>
                                <p class="font-semibold text-slate-900">
                                    Manage Schedules
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Edit, close, or cancel schedule slots.
                                </p>
                            </div>
                        </a>

                        <a 
                            href="appointments.php?status=pending" 
                            class="group flex items-start gap-4 rounded-2xl border border-slate-200 p-4 transition hover:border-[#036800]/30 hover:bg-[#036800]/5"
                        >
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>

                            <div>
                                <p class="font-semibold text-slate-900">
                                    Pending Requests
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Review appointments waiting for approval.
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
                                Admin Reminder
                            </h2>
                        </div>

                        <p class="mt-4 text-sm leading-6 text-slate-700">
                            Pending, approved, and completed appointments consume schedule slots. Cancelled appointments free the slot.
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Active Appointments
                    </p>

                    <div class="mt-3 flex items-end justify-between">
                        <p class="text-4xl font-bold tracking-tight text-slate-900">
                            <?= e($totalActiveAppointments) ?>
                        </p>

                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                            Pending + Approved
                        </span>
                    </div>
                </div>
            </aside>
        </section>
    </main>
</body>
</html>