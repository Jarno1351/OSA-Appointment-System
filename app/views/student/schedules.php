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
            COUNT(a.appointment_id) AS booked_slots,
            (s.max_slots - COUNT(a.appointment_id)) AS remaining_slots
        FROM schedules s
        LEFT JOIN appointments a
            ON s.schedule_id = a.schedule_id
            AND a.status IN ('pending', 'approved', 'completed')
        WHERE s.appointment_date >= CURDATE()
        AND s.status = 'available'
        GROUP BY 
            s.schedule_id,
            s.appointment_date,
            s.start_time,
            s.end_time,
            s.max_slots
        HAVING remaining_slots > 0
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

        return date('D, M j', strtotime($date));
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

$totalAvailableSchedules = count($schedules);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Schedules</title>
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
                            Available Schedules
                        </h1>

                        <p class="mt-3 max-w-2xl text-base leading-7 text-white/85">
                            Choose an available OSA clearance schedule and submit your appointment request.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
                        <a 
                            href="dashboard.php" 
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 px-5 py-3 text-sm font-semibold text-white ring-1 ring-white/25 transition hover:bg-white/15"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10" />
                            </svg>
                            Dashboard
                        </a>

                        <a 
                            href="my-appointments.php" 
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#ffc000] px-5 py-3 text-sm font-semibold text-black shadow-sm transition hover:bg-[#e6ad00]"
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

        <!-- Summary Bar -->
        <section class="mb-8 grid grid-cols-1 gap-5 lg:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#036800]/10 text-[#036800]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-slate-500">Available Schedules</p>
                        <p class="mt-1 text-3xl font-bold text-[#036800]"><?= e($totalAvailableSchedules) ?></p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                <div class="flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#ffc000]/20 text-[#036800]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 1010 10A10 10 0 0012 2z" />
                        </svg>
                    </div>

                    <div>
                        <p class="font-semibold text-slate-900">Booking Reminder</p>
                        <p class="mt-1 text-sm leading-6 text-slate-600">
                            Pending, approved, and completed appointments consume schedule slots. Please book only when you are sure you can attend.
                        </p>
                    </div>
                </div>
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
                    No available schedules
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    There are currently no open OSA clearance appointment schedules. Please check again later.
                </p>

                <a 
                    href="dashboard.php" 
                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-[#036800] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#025600]"
                >
                    Return to Dashboard
                </a>
            </section>
        <?php else: ?>
            <!-- Schedule Cards -->
            <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <?php foreach ($schedules as $schedule): ?>
                    <?php
                        $bookedSlots = (int) $schedule['booked_slots'];
                        $maxSlots = (int) $schedule['max_slots'];
                        $remainingSlots = (int) $schedule['remaining_slots'];
                        $usedPercentage = $maxSlots > 0 ? min(100, round(($bookedSlots / $maxSlots) * 100)) : 0;
                    ?>

                    <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="border-b border-slate-100 bg-slate-50/70 px-6 py-5">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <p class="text-sm font-medium text-[#036800]">
                                        <?= e(formatShortDateValue($schedule['appointment_date'])) ?>
                                    </p>

                                    <h2 class="mt-1 text-2xl font-bold text-slate-900">
                                        <?= e(formatDateValue($schedule['appointment_date'])) ?>
                                    </h2>

                                    <div class="mt-3 flex items-center gap-2 text-sm text-slate-600">
                                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>

                                        <span>
                                            <?= e(formatTimeValue($schedule['start_time'])) ?>
                                            -
                                            <?= e(formatTimeValue($schedule['end_time'])) ?>
                                        </span>
                                    </div>
                                </div>

                                <span class="inline-flex w-fit rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                                    Available
                                </span>
                            </div>
                        </div>

                        <div class="p-6">
                            <!-- Slot Info -->
                            <div class="grid grid-cols-3 gap-3">
                                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Max</p>
                                    <p class="mt-2 text-2xl font-bold text-slate-900"><?= e($maxSlots) ?></p>
                                </div>

                                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Booked</p>
                                    <p class="mt-2 text-2xl font-bold text-amber-600"><?= e($bookedSlots) ?></p>
                                </div>

                                <div class="rounded-2xl border border-slate-200 bg-white p-4">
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

                            <!-- Booking Form -->
                            <form method="POST" action="../../app/controllers/bookAppointmentHandler.php" class="mt-6 space-y-4">
                                <input type="hidden" name="schedule_id" value="<?= e($schedule['schedule_id']) ?>">

                                <div>
                                    <label for="purposeType-<?= e($schedule['schedule_id']) ?>" class="block text-sm font-semibold text-slate-700 mb-2">
                                        Appointment Purpose
                                    </label>

                                    <select
                                        id="purposeType-<?= e($schedule['schedule_id']) ?>"
                                        name="purposeType"
                                        class="purpose-type w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                        data-target="otherPurposeWrapper-<?= e($schedule['schedule_id']) ?>"
                                        required
                                    >
                                        <option value="Clearance Approval" selected>Clearance Approval</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>

                                <div 
                                    id="otherPurposeWrapper-<?= e($schedule['schedule_id']) ?>" 
                                    class="other-purpose-wrapper hidden"
                                >
                                    <label for="otherPurpose-<?= e($schedule['schedule_id']) ?>" class="block text-sm font-semibold text-slate-700 mb-2">
                                        Please specify your purpose
                                    </label>

                                    <input
                                        type="text"
                                        id="otherPurpose-<?= e($schedule['schedule_id']) ?>"
                                        name="otherPurpose"
                                        placeholder="Type your purpose here"
                                        class="other-purpose-input w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                    >
                                </div>

                                <button
                                    type="submit"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#036800] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#025600] focus:outline-none focus:ring-4 focus:ring-[#036800]/20"
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Book Appointment
                                </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>

    <script>
        document.querySelectorAll('.purpose-type').forEach(function (selectElement) {
            selectElement.addEventListener('change', function () {
                const targetId = this.dataset.target;
                const wrapper = document.getElementById(targetId);

                if (!wrapper) {
                    return;
                }

                const input = wrapper.querySelector('.other-purpose-input');

                if (this.value === 'Others') {
                    wrapper.classList.remove('hidden');

                    if (input) {
                        input.setAttribute('required', 'required');
                        input.focus();
                    }
                } else {
                    wrapper.classList.add('hidden');

                    if (input) {
                        input.removeAttribute('required');
                        input.value = '';
                    }
                }
            });
        });
    </script>
</body>
</html>