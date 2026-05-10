<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/flash.php';

$userId = (int) $_SESSION['user_id'];

$success = getFlash('success');
$error = getFlash('error');

try {
    $stmt = $pdo->prepare("
        SELECT 
            a.appointment_id,
            a.purpose,
            a.status,
            a.created_at,
            s.appointment_date,
            s.start_time,
            s.end_time
        FROM appointments a
        JOIN schedules s ON a.schedule_id = s.schedule_id
        WHERE a.user_id = :user_id
        ORDER BY s.appointment_date DESC, s.start_time DESC
    ");

    $stmt->execute([
        ':user_id' => $userId
    ]);

    $appointments = $stmt->fetchAll();
} catch (Exception $e) {
    $appointments = [];
    $error = 'Unable to load appointments.';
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

if (!function_exists('statusDescription')) {
    function statusDescription($status): string
    {
        return match ($status) {
            'pending' => 'Waiting for admin approval',
            'approved' => 'Approved by OSA',
            'completed' => 'Appointment completed',
            'cancelled' => 'Appointment cancelled',
            default => 'Unknown status'
        };
    }
}

if (!function_exists('formatDateValue')) {
    function formatDateValue($date): string
    {
        if (empty($date)) {
            return 'N/A';
        }

        return date('F j, Y', strtotime($date));
    }
}

if (!function_exists('formatShortDateValue')) {
    function formatShortDateValue($date): string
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

if (!function_exists('formatDateTimeValue')) {
    function formatDateTimeValue($dateTime): string
    {
        if (empty($dateTime)) {
            return 'N/A';
        }

        return date('M j, Y h:i A', strtotime($dateTime));
    }
}

$totalAppointments = count($appointments);
$pendingCount = 0;
$approvedCount = 0;
$completedCount = 0;

foreach ($appointments as $appointment) {
    if ($appointment['status'] === 'pending') {
        $pendingCount++;
    }

    if ($appointment['status'] === 'approved') {
        $approvedCount++;
    }

    if ($appointment['status'] === 'completed') {
        $completedCount++;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Appointments</title>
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
                            My Appointments
                        </h1>

                        <p class="mt-3 max-w-2xl text-base leading-7 text-white/85">
                            Track your OSA clearance appointment requests, review their status, and cancel active bookings when needed.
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
                            Book New Appointment
                        </a>

                        <a 
                            href="dashboard.php" 
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 px-5 py-3 text-sm font-semibold text-white ring-1 ring-white/25 transition hover:bg-white/15"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10" />
                            </svg>
                            Dashboard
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

        <!-- Summary Cards -->
        <section class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Appointments</p>
                        <h2 class="mt-2 text-3xl font-bold text-slate-900"><?= e($totalAppointments) ?></h2>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#036800]/10 text-[#036800]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 012-2z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-sm text-slate-500">All appointment records</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Pending</p>
                        <h2 class="mt-2 text-3xl font-bold text-amber-600"><?= e($pendingCount) ?></h2>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-amber-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-sm text-slate-500">Waiting for admin review</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Approved</p>
                        <h2 class="mt-2 text-3xl font-bold text-emerald-600"><?= e($approvedCount) ?></h2>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-sm text-slate-500">Accepted by OSA</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Completed</p>
                        <h2 class="mt-2 text-3xl font-bold text-blue-600"><?= e($completedCount) ?></h2>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-blue-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-sm text-slate-500">Finished appointments</p>
            </div>
        </section>

        <?php if (empty($appointments)): ?>
            <!-- Empty State -->
            <section class="rounded-3xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-slate-100">
                    <svg class="h-10 w-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 012-2z" />
                    </svg>
                </div>

                <h2 class="mt-5 text-xl font-bold text-slate-900">
                    You have no appointments yet
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    Book an available OSA clearance schedule to start tracking your appointment request.
                </p>

                <a 
                    href="schedules.php" 
                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-[#036800] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#025600]"
                >
                    Book your first appointment
                </a>
            </section>
        <?php else: ?>
            <!-- Desktop Table -->
            <section class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:block">
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">
                            Appointment History
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Review your appointment dates, purposes, and current statuses.
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Schedule</th>
                                <th class="px-6 py-4 font-semibold">Purpose</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold">Booked At</th>
                                <th class="px-6 py-4 font-semibold text-right">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($appointments as $appointment): ?>
                                <tr class="transition hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-900">
                                            <?= e(formatDateValue($appointment['appointment_date'])) ?>
                                        </div>

                                        <div class="mt-1 text-sm text-slate-500">
                                            <?= e(formatTimeValue($appointment['start_time'])) ?>
                                            -
                                            <?= e(formatTimeValue($appointment['end_time'])) ?>
                                        </div>
                                    </td>

                                    <td class="max-w-xs px-6 py-4 text-slate-600">
                                        <span class="line-clamp-2">
                                            <?= e($appointment['purpose']) ?>
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold <?= badgeClass($appointment['status']) ?>">
                                            <?= e(ucfirst($appointment['status'])) ?>
                                        </span>

                                        <p class="mt-2 text-xs text-slate-500">
                                            <?= e(statusDescription($appointment['status'])) ?>
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-slate-500">
                                        <?= e(formatDateTimeValue($appointment['created_at'])) ?>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <?php if (in_array($appointment['status'], ['pending', 'approved'], true)): ?>
                                            <form method="POST" action="../../app/controllers/deleteAppointmentHandler.php">
                                                <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">

                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center justify-center rounded-xl border border-red-200 px-3 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                                    onclick="return confirm('Cancel this appointment? This will remove your booking.');"
                                                >
                                                    Cancel
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-sm text-slate-400">No action</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Mobile Cards -->
            <section class="grid grid-cols-1 gap-5 lg:hidden">
                <?php foreach ($appointments as $appointment): ?>
                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-medium text-[#036800]">
                                    <?= e(formatShortDateValue($appointment['appointment_date'])) ?>
                                </p>

                                <h2 class="mt-1 text-xl font-bold text-slate-900">
                                    <?= e(formatDateValue($appointment['appointment_date'])) ?>
                                </h2>

                                <p class="mt-2 text-sm text-slate-500">
                                    <?= e(formatTimeValue($appointment['start_time'])) ?>
                                    -
                                    <?= e(formatTimeValue($appointment['end_time'])) ?>
                                </p>
                            </div>

                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold <?= badgeClass($appointment['status']) ?>">
                                <?= e(ucfirst($appointment['status'])) ?>
                            </span>
                        </div>

                        <div class="mt-5 rounded-2xl bg-slate-50 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                Purpose
                            </p>

                            <p class="mt-2 text-sm font-medium text-slate-800">
                                <?= e($appointment['purpose']) ?>
                            </p>
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-3">
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Status Details
                                </p>

                                <p class="mt-1 text-sm text-slate-700">
                                    <?= e(statusDescription($appointment['status'])) ?>
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Booked At
                                </p>

                                <p class="mt-1 text-sm text-slate-700">
                                    <?= e(formatDateTimeValue($appointment['created_at'])) ?>
                                </p>
                            </div>
                        </div>

                        <?php if (in_array($appointment['status'], ['pending', 'approved'], true)): ?>
                            <form method="POST" action="../../app/controllers/deleteAppointmentHandler.php" class="mt-5">
                                <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">

                                <button
                                    type="submit"
                                    class="inline-flex w-full items-center justify-center rounded-xl border border-red-200 px-4 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                    onclick="return confirm('Cancel this appointment? This will remove your booking.');"
                                >
                                    Cancel Appointment
                                </button>
                            </form>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>