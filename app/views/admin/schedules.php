<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/flash.php';

$success = getFlash('success');
$error = getFlash('error');

try {
    $stmt = $pdo->query("
        SELECT 
            s.schedule_id,
            s.appointment_date,
            s.start_time,
            s.end_time,
            s.max_slots,
            s.status,
            COUNT(a.appointment_id) AS booked_slots,
            (s.max_slots - COUNT(a.appointment_id)) AS remaining_slots
        FROM schedules s
        LEFT JOIN appointments a
            ON s.schedule_id = a.schedule_id
            AND a.status IN ('pending', 'approved', 'completed')
        WHERE s.status <> 'deleted'
        GROUP BY 
            s.schedule_id,
            s.appointment_date,
            s.start_time,
            s.end_time,
            s.max_slots,
            s.status
        ORDER BY s.appointment_date ASC, s.start_time ASC
    ");

    $schedules = $stmt->fetchAll();
} catch (Exception $e) {
    $schedules = [];
    $error = 'Unable to load schedules.';
}

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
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

if (!function_exists('scheduleStatusBadge')) {
    function scheduleStatusBadge($status, bool $isFull): string
    {
        if ($status === 'cancelled') {
            return 'bg-red-100 text-red-700 ring-1 ring-red-200';
        }

        if ($status === 'closed') {
            return 'bg-orange-100 text-orange-700 ring-1 ring-orange-200';
        }

        if ($isFull) {
            return 'bg-slate-100 text-slate-700 ring-1 ring-slate-200';
        }

        return 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200';
    }
}

if (!function_exists('scheduleStatusLabel')) {
    function scheduleStatusLabel($status, bool $isFull): string
    {
        if ($status === 'cancelled') {
            return 'Cancelled';
        }

        if ($status === 'closed') {
            return 'Closed';
        }

        if ($isFull) {
            return 'Full';
        }

        return 'Available';
    }
}

$totalSchedules = count($schedules);
$availableSchedules = 0;
$closedSchedules = 0;
$cancelledSchedules = 0;
$fullSchedules = 0;

foreach ($schedules as $schedule) {
    $isFull = (int) $schedule['remaining_slots'] <= 0;

    if ($schedule['status'] === 'available' && !$isFull) {
        $availableSchedules++;
    }

    if ($schedule['status'] === 'closed') {
        $closedSchedules++;
    }

    if ($schedule['status'] === 'cancelled') {
        $cancelledSchedules++;
    }

    if ($schedule['status'] === 'available' && $isFull) {
        $fullSchedules++;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Schedules</title>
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
                            Manage Schedules
                        </h1>

                        <p class="mt-3 max-w-2xl text-base leading-7 text-white/85">
                            Monitor schedule capacity, manage appointment slots, and control whether schedules are open, closed, cancelled, or deleted from the interface.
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
                            Appointments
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
        <section class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-5">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Schedules</p>
                <h2 class="mt-2 text-3xl font-bold text-slate-900"><?= e($totalSchedules) ?></h2>
                <p class="mt-4 text-sm text-slate-500">Visible schedule slots</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Available</p>
                <h2 class="mt-2 text-3xl font-bold text-emerald-600"><?= e($availableSchedules) ?></h2>
                <p class="mt-4 text-sm text-slate-500">Open and not full</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Full</p>
                <h2 class="mt-2 text-3xl font-bold text-slate-700"><?= e($fullSchedules) ?></h2>
                <p class="mt-4 text-sm text-slate-500">Reached slot capacity</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Closed</p>
                <h2 class="mt-2 text-3xl font-bold text-orange-600"><?= e($closedSchedules) ?></h2>
                <p class="mt-4 text-sm text-slate-500">Eligible for UI deletion</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Cancelled</p>
                <h2 class="mt-2 text-3xl font-bold text-red-600"><?= e($cancelledSchedules) ?></h2>
                <p class="mt-4 text-sm text-slate-500">No longer active</p>
            </div>
        </section>

        <?php if (empty($schedules)): ?>
            <!-- Empty State -->
            <section class="rounded-3xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-slate-100">
                    <svg class="h-10 w-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                    </svg>
                </div>

                <h2 class="mt-5 text-xl font-bold text-slate-900">
                    No schedules available
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    No visible schedules are currently available. Deleted schedules are hidden from this page but remain stored in the database.
                </p>

                <a 
                    href="create-schedule.php" 
                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-[#036800] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#025600]"
                >
                    Create Schedule
                </a>
            </section>
        <?php else: ?>
            <!-- Desktop Table -->
            <section class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:block">
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">
                            Schedule List
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Showing <?= e(count($schedules)) ?> visible schedule slot(s).
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Schedule</th>
                                <th class="px-6 py-4 font-semibold">Capacity</th>
                                <th class="px-6 py-4 font-semibold">Usage</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($schedules as $schedule): ?>
                                <?php
                                    $maxSlots = (int) $schedule['max_slots'];
                                    $bookedSlots = (int) $schedule['booked_slots'];
                                    $remainingSlots = (int) $schedule['remaining_slots'];
                                    $isFull = $remainingSlots <= 0;
                                    $usedPercentage = $maxSlots > 0 ? min(100, round(($bookedSlots / $maxSlots) * 100)) : 0;
                                    $statusLabel = scheduleStatusLabel($schedule['status'], $isFull);
                                    $statusClass = scheduleStatusBadge($schedule['status'], $isFull);
                                ?>

                                <tr class="transition hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-900">
                                            <?= e(formatDateValue($schedule['appointment_date'])) ?>
                                        </div>

                                        <div class="mt-1 text-sm text-slate-500">
                                            <?= e(formatTimeValue($schedule['start_time'])) ?>
                                            -
                                            <?= e(formatTimeValue($schedule['end_time'])) ?>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="grid grid-cols-3 gap-2">
                                            <div>
                                                <p class="text-xs text-slate-500">Max</p>
                                                <p class="font-bold text-slate-900"><?= e($maxSlots) ?></p>
                                            </div>

                                            <div>
                                                <p class="text-xs text-slate-500">Booked</p>
                                                <p class="font-bold text-amber-600"><?= e($bookedSlots) ?></p>
                                            </div>

                                            <div>
                                                <p class="text-xs text-slate-500">Left</p>
                                                <p class="font-bold text-[#036800]"><?= e($remainingSlots) ?></p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="w-40">
                                            <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                                                <span>Used</span>
                                                <span><?= e($usedPercentage) ?>%</span>
                                            </div>

                                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                                                <div 
                                                    class="h-full rounded-full bg-[#036800]" 
                                                    style="width: <?= e($usedPercentage) ?>%;"
                                                ></div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold <?= e($statusClass) ?>">
                                            <?= e($statusLabel) ?>
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <a
                                                href="view-schedule.php?schedule_id=<?= e($schedule['schedule_id']) ?>"
                                                class="inline-flex items-center justify-center rounded-xl border border-[#036800]/20 px-3 py-2 text-sm font-semibold text-[#036800] transition hover:bg-[#036800]/5"
                                            >
                                                View
                                            </a>

                                            <a
                                                href="edit-schedule.php?schedule_id=<?= e($schedule['schedule_id']) ?>"
                                                class="inline-flex items-center justify-center rounded-xl border border-blue-200 px-3 py-2 text-sm font-semibold text-blue-600 transition hover:bg-blue-50"
                                            >
                                                Edit
                                            </a>

                                            <form method="POST" action="../../app/controllers/updateScheduleStatusHandler.php" class="inline-flex gap-2">
                                                <input type="hidden" name="schedule_id" value="<?= e($schedule['schedule_id']) ?>">

                                                <?php if ($schedule['status'] === 'available'): ?>
                                                    <button 
                                                        type="submit"
                                                        name="status" 
                                                        value="closed" 
                                                        class="inline-flex items-center justify-center rounded-xl border border-orange-200 px-3 py-2 text-sm font-semibold text-orange-600 transition hover:bg-orange-50"
                                                    >
                                                        Close
                                                    </button>

                                                    <button 
                                                        type="submit"
                                                        name="status" 
                                                        value="cancelled" 
                                                        class="inline-flex items-center justify-center rounded-xl border border-red-200 px-3 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                                        onclick="return confirm('Cancel this schedule? Students will no longer be able to book it.');"
                                                    >
                                                        Cancel
                                                    </button>
                                                <?php elseif ($schedule['status'] === 'closed'): ?>
                                                    <button 
                                                        type="submit"
                                                        name="status" 
                                                        value="available" 
                                                        class="inline-flex items-center justify-center rounded-xl border border-emerald-200 px-3 py-2 text-sm font-semibold text-emerald-600 transition hover:bg-emerald-50"
                                                    >
                                                        Reopen
                                                    </button>

                                                    <button 
                                                        type="submit"
                                                        name="status" 
                                                        value="cancelled" 
                                                        class="inline-flex items-center justify-center rounded-xl border border-red-200 px-3 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                                        onclick="return confirm('Cancel this schedule? Students will no longer be able to book it.');"
                                                    >
                                                        Cancel
                                                    </button>

                                                    <button 
                                                        type="submit"
                                                        name="status" 
                                                        value="deleted" 
                                                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                                                        onclick="return confirm('Delete this schedule from the UI? It will still remain in the database for logs.');"
                                                    >
                                                        Delete
                                                    </button>
                                                <?php elseif ($schedule['status'] === 'cancelled'): ?>
                                                    <button 
                                                        type="submit"
                                                        name="status" 
                                                        value="available" 
                                                        class="inline-flex items-center justify-center rounded-xl border border-emerald-200 px-3 py-2 text-sm font-semibold text-emerald-600 transition hover:bg-emerald-50"
                                                    >
                                                        Restore
                                                    </button>
                                                <?php endif; ?>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Mobile / Tablet Cards -->
            <section class="grid grid-cols-1 gap-5 xl:hidden">
                <?php foreach ($schedules as $schedule): ?>
                    <?php
                        $maxSlots = (int) $schedule['max_slots'];
                        $bookedSlots = (int) $schedule['booked_slots'];
                        $remainingSlots = (int) $schedule['remaining_slots'];
                        $isFull = $remainingSlots <= 0;
                        $usedPercentage = $maxSlots > 0 ? min(100, round(($bookedSlots / $maxSlots) * 100)) : 0;
                        $statusLabel = scheduleStatusLabel($schedule['status'], $isFull);
                        $statusClass = scheduleStatusBadge($schedule['status'], $isFull);
                    ?>

                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="text-sm font-medium text-[#036800]">
                                    <?= e(formatShortDateValue($schedule['appointment_date'])) ?>
                                </p>

                                <h2 class="mt-1 text-xl font-bold text-slate-900">
                                    <?= e(formatDateValue($schedule['appointment_date'])) ?>
                                </h2>

                                <p class="mt-2 text-sm text-slate-500">
                                    <?= e(formatTimeValue($schedule['start_time'])) ?>
                                    -
                                    <?= e(formatTimeValue($schedule['end_time'])) ?>
                                </p>
                            </div>

                            <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-semibold <?= e($statusClass) ?>">
                                <?= e($statusLabel) ?>
                            </span>
                        </div>

                        <div class="mt-5 grid grid-cols-3 gap-3">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Max</p>
                                <p class="mt-2 text-2xl font-bold text-slate-900"><?= e($maxSlots) ?></p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Booked</p>
                                <p class="mt-2 text-2xl font-bold text-amber-600"><?= e($bookedSlots) ?></p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Left</p>
                                <p class="mt-2 text-2xl font-bold text-[#036800]"><?= e($remainingSlots) ?></p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                                <span>Slot usage</span>
                                <span><?= e($usedPercentage) ?>%</span>
                            </div>

                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                                <div 
                                    class="h-full rounded-full bg-[#036800]" 
                                    style="width: <?= e($usedPercentage) ?>%;"
                                ></div>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-wrap gap-3">
                            <a
                                href="view-schedule.php?schedule_id=<?= e($schedule['schedule_id']) ?>"
                                class="inline-flex items-center justify-center rounded-xl border border-[#036800]/20 px-4 py-2 text-sm font-semibold text-[#036800] transition hover:bg-[#036800]/5"
                            >
                                View Students
                            </a>

                            <a
                                href="edit-schedule.php?schedule_id=<?= e($schedule['schedule_id']) ?>"
                                class="inline-flex items-center justify-center rounded-xl border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-600 transition hover:bg-blue-50"
                            >
                                Edit
                            </a>

                            <form method="POST" action="../../app/controllers/updateScheduleStatusHandler.php" class="flex flex-wrap gap-3">
                                <input type="hidden" name="schedule_id" value="<?= e($schedule['schedule_id']) ?>">

                                <?php if ($schedule['status'] === 'available'): ?>
                                    <button 
                                        type="submit"
                                        name="status" 
                                        value="closed" 
                                        class="inline-flex items-center justify-center rounded-xl border border-orange-200 px-4 py-2 text-sm font-semibold text-orange-600 transition hover:bg-orange-50"
                                    >
                                        Close
                                    </button>

                                    <button 
                                        type="submit"
                                        name="status" 
                                        value="cancelled" 
                                        class="inline-flex items-center justify-center rounded-xl border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                        onclick="return confirm('Cancel this schedule? Students will no longer be able to book it.');"
                                    >
                                        Cancel
                                    </button>
                                <?php elseif ($schedule['status'] === 'closed'): ?>
                                    <button 
                                        type="submit"
                                        name="status" 
                                        value="available" 
                                        class="inline-flex items-center justify-center rounded-xl border border-emerald-200 px-4 py-2 text-sm font-semibold text-emerald-600 transition hover:bg-emerald-50"
                                    >
                                        Reopen
                                    </button>

                                    <button 
                                        type="submit"
                                        name="status" 
                                        value="cancelled" 
                                        class="inline-flex items-center justify-center rounded-xl border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                        onclick="return confirm('Cancel this schedule? Students will no longer be able to book it.');"
                                    >
                                        Cancel
                                    </button>

                                    <button 
                                        type="submit"
                                        name="status" 
                                        value="deleted" 
                                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                                        onclick="return confirm('Delete this schedule? It will still remain in the database for logs.');"
                                    >
                                        Delete
                                    </button>
                                <?php elseif ($schedule['status'] === 'cancelled'): ?>
                                    <button 
                                        type="submit"
                                        name="status" 
                                        value="available" 
                                        class="inline-flex items-center justify-center rounded-xl border border-emerald-200 px-4 py-2 text-sm font-semibold text-emerald-600 transition hover:bg-emerald-50"
                                    >
                                        Restore
                                    </button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>