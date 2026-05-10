<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/flash.php';

$scheduleId = (int) ($_GET['schedule_id'] ?? 0);

$error = getFlash('error');
$success = getFlash('success');
$old = $_SESSION['old'] ?? [];

unset($_SESSION['old']);

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('oldValue')) {
    function oldValue(string $key, array $old, $default = ''): string
    {
        return e($old[$key] ?? $default);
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

if (!function_exists('formatTimeValue')) {
    function formatTimeValue($time): string
    {
        if (empty($time)) {
            return 'N/A';
        }

        return date('h:i A', strtotime($time));
    }
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            s.schedule_id,
            s.appointment_date,
            s.start_time,
            s.end_time,
            s.max_slots,
            COUNT(a.appointment_id) AS consumed_slots
        FROM schedules s
        LEFT JOIN appointments a
            ON s.schedule_id = a.schedule_id
            AND a.status IN ('pending', 'approved', 'completed')
        WHERE s.schedule_id = :schedule_id
        GROUP BY 
            s.schedule_id,
            s.appointment_date,
            s.start_time,
            s.end_time,
            s.max_slots
        LIMIT 1
    ");

    $stmt->execute([
        ':schedule_id' => $scheduleId
    ]);

    $schedule = $stmt->fetch();

} catch (Exception $e) {
    $schedule = null;
}

$today = date('Y-m-d');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Schedule</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-50">
    <?php require_once __DIR__ . '/../layouts/top-navbar.php'; ?>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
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
                            Edit Schedule
                        </h1>

                        <p class="mt-3 max-w-2xl text-base leading-7 text-white/85">
                            Update the date, time range, and capacity of an existing OSA clearance appointment schedule.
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
                            Back to Schedules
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

        <?php if (!$schedule): ?>
            <section class="rounded-3xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-slate-100">
                    <svg class="h-10 w-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                    </svg>
                </div>

                <h2 class="mt-5 text-xl font-bold text-slate-900">
                    Schedule not found
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    The selected schedule does not exist or may have been removed.
                </p>

                <a 
                    href="schedules.php" 
                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-[#036800] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#025600]"
                >
                    Return to Schedules
                </a>
            </section>
        <?php else: ?>
            <section class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <!-- Form -->
                <div class="lg:col-span-2">
                    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-200 px-6 py-5">
                            <h2 class="text-lg font-semibold text-slate-900">
                                Schedule Information
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Modify this schedule carefully. Existing consumed slots cannot be ignored when changing capacity.
                            </p>
                        </div>

                        <form method="POST" action="../../app/controllers/updateScheduleHandler.php" class="p-6 space-y-6">
                            <input type="hidden" name="schedule_id" value="<?= e($schedule['schedule_id']) ?>">

                            <div class="rounded-2xl border border-[#ffc000]/40 bg-[#ffc000]/10 p-4">
                                <div class="flex items-start gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#ffc000] text-black">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 1010 10A10 10 0 0012 2z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">
                                            Capacity rule
                                        </p>

                                        <p class="mt-1 text-sm leading-6 text-slate-700">
                                            This schedule currently has 
                                            <strong><?= e($schedule['consumed_slots']) ?></strong>
                                            consumed slot(s). Max slots cannot be lower than this number.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="appointmentDate" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Appointment Date
                                </label>

                                <input
                                    type="date"
                                    id="appointmentDate"
                                    name="appointmentDate"
                                    min="<?= e($today) ?>"
                                    value="<?= oldValue('appointmentDate', $old, $schedule['appointment_date']) ?>"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                    required
                                >

                                <p class="mt-2 text-xs text-slate-500">
                                    Current date: <?= e(formatDateValue($schedule['appointment_date'])) ?>
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                <div>
                                    <label for="startTime" class="block text-sm font-semibold text-slate-700 mb-2">
                                        Start Time
                                    </label>

                                    <input
                                        type="time"
                                        id="startTime"
                                        name="startTime"
                                        value="<?= oldValue('startTime', $old, $schedule['start_time']) ?>"
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                        required
                                    >

                                    <p class="mt-2 text-xs text-slate-500">
                                        Current start: <?= e(formatTimeValue($schedule['start_time'])) ?>
                                    </p>
                                </div>

                                <div>
                                    <label for="endTime" class="block text-sm font-semibold text-slate-700 mb-2">
                                        End Time
                                    </label>

                                    <input
                                        type="time"
                                        id="endTime"
                                        name="endTime"
                                        value="<?= oldValue('endTime', $old, $schedule['end_time']) ?>"
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                        required
                                    >

                                    <p class="mt-2 text-xs text-slate-500">
                                        Current end: <?= e(formatTimeValue($schedule['end_time'])) ?>
                                    </p>
                                </div>
                            </div>

                            <div>
                                <label for="maxSlots" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Max Slots
                                </label>

                                <input
                                    type="number"
                                    id="maxSlots"
                                    name="maxSlots"
                                    min="<?= e($schedule['consumed_slots']) ?>"
                                    value="<?= oldValue('maxSlots', $old, $schedule['max_slots']) ?>"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                    required
                                >

                                <p class="mt-2 text-xs text-slate-500">
                                    Minimum allowed: <?= e($schedule['consumed_slots']) ?> slot(s)
                                </p>
                            </div>

                            <div class="flex flex-col gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">
                                <a
                                    href="schedules.php"
                                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                                >
                                    Cancel
                                </a>

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#036800] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#025600] focus:outline-none focus:ring-4 focus:ring-[#036800]/20"
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Update Schedule
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Side Panel -->
                <aside class="space-y-6">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-semibold text-slate-900">
                            Current Schedule
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Existing values before update.
                        </p>

                        <div class="mt-5 space-y-4">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Date
                                </p>

                                <p class="mt-2 font-semibold text-slate-900">
                                    <?= e(formatDateValue($schedule['appointment_date'])) ?>
                                </p>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Start
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(formatTimeValue($schedule['start_time'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        End
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(formatTimeValue($schedule['end_time'])) ?>
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Max Slots
                                    </p>

                                    <p class="mt-2 text-2xl font-bold text-slate-900">
                                        <?= e($schedule['max_slots']) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-[#036800]/10 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-[#036800]">
                                        Consumed
                                    </p>

                                    <p class="mt-2 text-2xl font-bold text-[#036800]">
                                        <?= e($schedule['consumed_slots']) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                            <h2 class="text-lg font-semibold text-slate-900">
                                Update Checklist
                            </h2>
                        </div>

                        <div class="p-6 space-y-5">
                            <div class="flex gap-4">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#036800] text-sm font-bold text-white">
                                    1
                                </div>

                                <div>
                                    <p class="text-sm font-semibold text-slate-900">
                                        Verify the date
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Make sure students can still attend the updated schedule.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#036800] text-sm font-bold text-white">
                                    2
                                </div>

                                <div>
                                    <p class="text-sm font-semibold text-slate-900">
                                        Check time range
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        End time must be later than start time.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#036800] text-sm font-bold text-white">
                                    3
                                </div>

                                <div>
                                    <p class="text-sm font-semibold text-slate-900">
                                        Protect existing bookings
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Max slots cannot be lower than consumed slots.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>