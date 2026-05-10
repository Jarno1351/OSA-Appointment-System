<?php

require_once __DIR__ . '/../../config/database.php';

$scheduleId = (int) ($_GET['schedule_id'] ?? 0);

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

try {
    $stmt = $pdo->prepare("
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

    $stmt = $pdo->prepare("
        SELECT 
            a.appointment_id,
            a.purpose,
            a.status,
            a.created_at,
            u.username,
            u.email,
            sp.student_number,
            sp.first_name,
            sp.middle_name,
            sp.last_name,
            sp.college,
            sp.course,
            sp.year_level
        FROM appointments a
        JOIN users u ON a.user_id = u.user_id
        JOIN student_profiles sp ON u.user_id = sp.user_id
        WHERE a.schedule_id = :schedule_id
        AND a.status IN ('approved', 'completed')
        ORDER BY a.created_at ASC
    ");

    $stmt->execute([
        ':schedule_id' => $scheduleId
    ]);

    $students = $stmt->fetchAll();

} catch (Exception $exception) {
    $schedule = null;
    $students = [];
}

$totalStudents = count($students);
$approvedCount = 0;
$completedCount = 0;

foreach ($students as $student) {
    if ($student['status'] === 'approved') {
        $approvedCount++;
    }

    if ($student['status'] === 'completed') {
        $completedCount++;
    }
}

$maxSlots = $schedule ? (int) $schedule['max_slots'] : 0;
$bookedSlots = $schedule ? (int) $schedule['booked_slots'] : 0;
$remainingSlots = $schedule ? (int) $schedule['remaining_slots'] : 0;
$isFull = $remainingSlots <= 0;
$usedPercentage = $maxSlots > 0 ? min(100, round(($bookedSlots / $maxSlots) * 100)) : 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Schedule Details</title>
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
                            Schedule Details
                        </h1>

                        <p class="mt-3 max-w-2xl text-base leading-7 text-white/85">
                            Review schedule capacity and view students with approved or completed appointments.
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

                        <?php if ($schedule): ?>
                            <a 
                                href="edit-schedule.php?schedule_id=<?= e($schedule['schedule_id']) ?>" 
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 px-5 py-3 text-sm font-semibold text-white ring-1 ring-white/25 transition hover:bg-white/15"
                            >
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                </svg>
                                Edit Schedule
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <?php if (!$schedule): ?>
            <!-- Empty State -->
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
                    The selected schedule may not exist or may have been removed.
                </p>

                <a 
                    href="schedules.php" 
                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-[#036800] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#025600]"
                >
                    Return to Schedules
                </a>
            </section>
        <?php else: ?>
            <!-- Schedule Overview -->
            <section class="mb-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 bg-slate-50/70 px-6 py-5">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="text-sm font-medium text-[#036800]">
                                    <?= e(formatShortDateValue($schedule['appointment_date'])) ?>
                                </p>

                                <h2 class="mt-1 text-2xl font-bold text-slate-900">
                                    <?= e(formatDateValue($schedule['appointment_date'])) ?>
                                </h2>

                                <p class="mt-3 flex items-center gap-2 text-sm text-slate-600">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>

                                    <?= e(formatTimeValue($schedule['start_time'])) ?>
                                    -
                                    <?= e(formatTimeValue($schedule['end_time'])) ?>
                                </p>
                            </div>

                            <?php if ($isFull): ?>
                                <span class="inline-flex w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 ring-1 ring-slate-200">
                                    Full
                                </span>
                            <?php else: ?>
                                <span class="inline-flex w-fit rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                                    Available
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                                <p class="text-sm font-medium text-slate-500">Max Slots</p>
                                <p class="mt-2 text-3xl font-bold text-slate-900">
                                    <?= e($maxSlots) ?>
                                </p>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                                <p class="text-sm font-medium text-slate-500">Booked Slots</p>
                                <p class="mt-2 text-3xl font-bold text-amber-600">
                                    <?= e($bookedSlots) ?>
                                </p>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                                <p class="text-sm font-medium text-slate-500">Remaining Slots</p>
                                <p class="mt-2 text-3xl font-bold text-[#036800]">
                                    <?= e($remainingSlots) ?>
                                </p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <div class="flex items-center justify-between text-sm font-medium text-slate-500">
                                <span>Slot usage</span>
                                <span><?= e($usedPercentage) ?>%</span>
                            </div>

                            <div class="mt-2 h-3 overflow-hidden rounded-full bg-slate-100">
                                <div 
                                    class="h-full rounded-full bg-[#036800]" 
                                    style="width: <?= e($usedPercentage) ?>%;"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="space-y-6">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-semibold text-slate-900">
                            Accepted Students
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Only approved and completed appointments are shown here.
                        </p>

                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-emerald-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">
                                    Approved
                                </p>

                                <p class="mt-2 text-2xl font-bold text-emerald-700">
                                    <?= e($approvedCount) ?>
                                </p>
                            </div>

                            <div class="rounded-2xl bg-blue-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-blue-700">
                                    Completed
                                </p>

                                <p class="mt-2 text-2xl font-bold text-blue-700">
                                    <?= e($completedCount) ?>
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 rounded-2xl bg-slate-50 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                Total Listed
                            </p>

                            <p class="mt-2 text-2xl font-bold text-slate-900">
                                <?= e($totalStudents) ?>
                            </p>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-3xl border border-[#ffc000]/40 bg-[#ffc000]/10 shadow-sm">
                        <div class="p-6">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#ffc000] text-black">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 1010 10A10 10 0 0012 2z" />
                                    </svg>
                                </div>

                                <h2 class="text-lg font-semibold text-slate-900">
                                    Display Rule
                                </h2>
                            </div>

                            <p class="mt-4 text-sm leading-6 text-slate-700">
                                Pending and cancelled appointments are hidden on this page. This list shows only students whose appointments were accepted.
                            </p>
                        </div>
                    </div>
                </aside>
            </section>

            <?php if (empty($students)): ?>
                <!-- Empty Students -->
                <section class="rounded-3xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">
                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-slate-100">
                        <svg class="h-10 w-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m8-6a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>

                    <h2 class="mt-5 text-xl font-bold text-slate-900">
                        No accepted students yet
                    </h2>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                        Approved and completed appointments for this schedule will appear here.
                    </p>
                </section>
            <?php else: ?>
                <!-- Desktop Table -->
                <section class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:block">
                    <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">
                                Students Booked
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Showing <?= e($totalStudents) ?> accepted student appointment(s).
                            </p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Student</th>
                                    <th class="px-6 py-4 font-semibold">College / Course</th>
                                    <th class="px-6 py-4 font-semibold">Purpose</th>
                                    <th class="px-6 py-4 font-semibold">Status</th>
                                    <th class="px-6 py-4 font-semibold">Booked At</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($students as $student): ?>
                                    <?php
                                        $fullName = trim(
                                            displayValue($student['first_name'], '') . ' ' .
                                            displayValue($student['middle_name'], '') . ' ' .
                                            displayValue($student['last_name'], '')
                                        );

                                        if ($fullName === '') {
                                            $fullName = 'Unnamed Student';
                                        }
                                    ?>

                                    <tr class="transition hover:bg-slate-50">
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-slate-900">
                                                <?= e($fullName) ?>
                                            </div>

                                            <div class="mt-1 text-xs text-slate-500">
                                                <?= e(displayValue($student['student_number'])) ?>
                                                ·
                                                <?= e(displayValue($student['email'])) ?>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="font-medium text-slate-900">
                                                <?= e(displayValue($student['college'])) ?>
                                            </div>

                                            <div class="mt-1 text-xs text-slate-500">
                                                <?= e(displayValue($student['course'])) ?>
                                                ·
                                                <?= e(displayValue($student['year_level'])) ?>
                                            </div>
                                        </td>

                                        <td class="max-w-xs px-6 py-4 text-slate-600">
                                            <span class="line-clamp-2">
                                                <?= e(displayValue($student['purpose'], 'No purpose provided')) ?>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold <?= badgeClass($student['status']) ?>">
                                                <?= e(ucfirst(displayValue($student['status'], 'unknown'))) ?>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-slate-500">
                                            <?= e(formatDateTimeValue($student['created_at'])) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Mobile / Tablet Cards -->
                <section class="grid grid-cols-1 gap-5 xl:hidden">
                    <?php foreach ($students as $student): ?>
                        <?php
                            $fullName = trim(
                                displayValue($student['first_name'], '') . ' ' .
                                displayValue($student['middle_name'], '') . ' ' .
                                displayValue($student['last_name'], '')
                            );

                            if ($fullName === '') {
                                $fullName = 'Unnamed Student';
                            }
                        ?>

                        <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <p class="text-sm font-medium text-[#036800]">
                                        <?= e(displayValue($student['student_number'])) ?>
                                    </p>

                                    <h2 class="mt-1 text-xl font-bold text-slate-900">
                                        <?= e($fullName) ?>
                                    </h2>

                                    <p class="mt-2 text-sm text-slate-500">
                                        <?= e(displayValue($student['email'])) ?>
                                    </p>
                                </div>

                                <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-semibold <?= badgeClass($student['status']) ?>">
                                    <?= e(ucfirst(displayValue($student['status'], 'unknown'))) ?>
                                </span>
                            </div>

                            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        College / Course
                                    </p>

                                    <p class="mt-2 text-sm font-semibold text-slate-800">
                                        <?= e(displayValue($student['college'])) ?>
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        <?= e(displayValue($student['course'])) ?>
                                        ·
                                        <?= e(displayValue($student['year_level'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Booked At
                                    </p>

                                    <p class="mt-2 text-sm font-semibold text-slate-800">
                                        <?= e(formatDateTimeValue($student['created_at'])) ?>
                                    </p>
                                </div>
                            </div>

                            <div class="mt-4 rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Purpose
                                </p>

                                <p class="mt-2 text-sm text-slate-700">
                                    <?= e(displayValue($student['purpose'], 'No purpose provided')) ?>
                                </p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>