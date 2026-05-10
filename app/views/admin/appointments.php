<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/flash.php';

$success = getFlash('success');
$error = getFlash('error');

$statusFilter = $_GET['status'] ?? 'all';

$allowedFilters = ['all', 'pending', 'approved', 'completed', 'cancelled'];

if (!in_array($statusFilter, $allowedFilters, true)) {
    $statusFilter = 'all';
}

try {
    if ($statusFilter === 'all') {
        $stmt = $pdo->query("
            SELECT 
                a.appointment_id,
                a.purpose,
                a.status,
                a.created_at,
                s.appointment_date,
                s.start_time,
                s.end_time,
                u.email,
                sp.student_number,
                sp.first_name,
                sp.last_name,
                sp.college,
                sp.course,
                sp.year_level
            FROM appointments a
            JOIN schedules s ON a.schedule_id = s.schedule_id
            JOIN users u ON a.user_id = u.user_id
            JOIN student_profiles sp ON u.user_id = sp.user_id
            ORDER BY a.created_at DESC
        ");

        $appointments = $stmt->fetchAll();
    } else {
        $stmt = $pdo->prepare("
            SELECT 
                a.appointment_id,
                a.purpose,
                a.status,
                a.created_at,
                s.appointment_date,
                s.start_time,
                s.end_time,
                u.email,
                sp.student_number,
                sp.first_name,
                sp.last_name,
                sp.college,
                sp.course,
                sp.year_level
            FROM appointments a
            JOIN schedules s ON a.schedule_id = s.schedule_id
            JOIN users u ON a.user_id = u.user_id
            JOIN student_profiles sp ON u.user_id = sp.user_id
            WHERE a.status = :status
            ORDER BY a.created_at DESC
        ");

        $stmt->execute([
            ':status' => $statusFilter
        ]);

        $appointments = $stmt->fetchAll();
    }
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

if (!function_exists('filterClass')) {
    function filterClass(string $filter, string $statusFilter): string
    {
        return $statusFilter === $filter
            ? 'bg-[#036800] text-white shadow-sm'
            : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50';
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

$filterCounts = [
    'all' => count($appointments),
    'pending' => 0,
    'approved' => 0,
    'completed' => 0,
    'cancelled' => 0,
];

try {
    $countStmt = $pdo->query("
        SELECT status, COUNT(*) AS total
        FROM appointments
        GROUP BY status
    ");

    $statusCounts = [
        'pending' => 0,
        'approved' => 0,
        'completed' => 0,
        'cancelled' => 0,
    ];

    foreach ($countStmt->fetchAll() as $row) {
        if (isset($statusCounts[$row['status']])) {
            $statusCounts[$row['status']] = (int) $row['total'];
        }
    }

    $filterCounts['pending'] = $statusCounts['pending'];
    $filterCounts['approved'] = $statusCounts['approved'];
    $filterCounts['completed'] = $statusCounts['completed'];
    $filterCounts['cancelled'] = $statusCounts['cancelled'];
    $filterCounts['all'] = array_sum($statusCounts);
} catch (Exception $e) {
    // Keep default counts if this optional count query fails.
}

$filters = [
    'all' => 'All',
    'pending' => 'Pending',
    'approved' => 'Approved',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled',
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Appointments</title>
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
                            Manage Appointments
                        </h1>

                        <p class="mt-3 max-w-2xl text-base leading-7 text-white/85">
                            Review student appointment requests, approve pending bookings, and update appointment status.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
                        <a 
                            href="schedules.php" 
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 px-5 py-3 text-sm font-semibold text-white ring-1 ring-white/25 transition hover:bg-white/15"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                            </svg>
                            Manage Schedules
                        </a>

                        <a 
                            href="create-schedule.php" 
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#ffc000] px-5 py-3 text-sm font-semibold text-black shadow-sm transition hover:bg-[#e6ad00]"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Create Schedule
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

        <!-- Filter Tabs -->
        <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
            <div class="flex flex-wrap gap-2">
                <?php foreach ($filters as $filter => $label): ?>
                    <a
                        href="?status=<?= e($filter) ?>"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition <?= filterClass($filter, $statusFilter) ?>"
                    >
                        <span><?= e($label) ?></span>

                        <span class="<?= $statusFilter === $filter ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' ?> rounded-full px-2 py-0.5 text-xs font-bold">
                            <?= e($filterCounts[$filter] ?? 0) ?>
                        </span>
                    </a>
                <?php endforeach; ?>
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
                    No appointments found
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    There are no appointments under the selected status filter.
                </p>

                <a 
                    href="appointments.php" 
                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-[#036800] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#025600]"
                >
                    View all appointments
                </a>
            </section>
        <?php else: ?>
            <!-- Desktop Table -->
            <section class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:block">
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">
                            Appointment Requests
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Showing <?= e(count($appointments)) ?> appointment(s) for the selected filter.
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Student</th>
                                <th class="px-6 py-4 font-semibold">Schedule</th>
                                <th class="px-6 py-4 font-semibold">Purpose</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold">Booked At</th>
                                <th class="px-6 py-4 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($appointments as $appointment): ?>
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

                                        <div class="mt-1 text-xs text-slate-400">
                                            <?= e(displayValue($appointment['email'])) ?>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="font-medium text-slate-900">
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
                                            <?= e(displayValue($appointment['purpose'], 'No purpose provided')) ?>
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold <?= badgeClass($appointment['status']) ?>">
                                            <?= e(ucfirst(displayValue($appointment['status'], 'unknown'))) ?>
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-slate-500">
                                        <?= e(formatDateTimeValue($appointment['created_at'])) ?>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-3">
                                            <a
                                                href="view-appointment.php?appointment_id=<?= e($appointment['appointment_id']) ?>"
                                                class="inline-flex items-center justify-center rounded-xl border border-[#036800]/20 px-3 py-2 text-sm font-semibold text-[#036800] transition hover:bg-[#036800]/5"
                                            >
                                                View
                                            </a>

                                            <?php if ($appointment['status'] === 'pending'): ?>
                                                <form method="POST" action="../../app/controllers/updateAppointmentStatusHandler.php">
                                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                                    <input type="hidden" name="status" value="approved">

                                                    <button 
                                                        type="submit" 
                                                        class="inline-flex items-center justify-center rounded-xl border border-emerald-200 px-3 py-2 text-sm font-semibold text-emerald-600 transition hover:bg-emerald-50"
                                                    >
                                                        Approve
                                                    </button>
                                                </form>

                                                <form method="POST" action="../../app/controllers/updateAppointmentStatusHandler.php">
                                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                                    <input type="hidden" name="status" value="cancelled">

                                                    <button 
                                                        type="submit" 
                                                        class="inline-flex items-center justify-center rounded-xl border border-red-200 px-3 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                                        onclick="return confirm('Cancel this appointment?');"
                                                    >
                                                        Cancel
                                                    </button>
                                                </form>
                                            <?php elseif ($appointment['status'] === 'approved'): ?>
                                                <form method="POST" action="../../app/controllers/updateAppointmentStatusHandler.php">
                                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                                    <input type="hidden" name="status" value="completed">

                                                    <button 
                                                        type="submit" 
                                                        class="inline-flex items-center justify-center rounded-xl border border-blue-200 px-3 py-2 text-sm font-semibold text-blue-600 transition hover:bg-blue-50"
                                                    >
                                                        Complete
                                                    </button>
                                                </form>

                                                <form method="POST" action="../../app/controllers/updateAppointmentStatusHandler.php">
                                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                                    <input type="hidden" name="status" value="cancelled">

                                                    <button 
                                                        type="submit" 
                                                        class="inline-flex items-center justify-center rounded-xl border border-red-200 px-3 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                                        onclick="return confirm('Cancel this appointment?');"
                                                    >
                                                        Cancel
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="inline-flex items-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-medium text-slate-400">
                                                    No actions
                                                </span>
                                            <?php endif; ?>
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
                <?php foreach ($appointments as $appointment): ?>
                    <?php
                        $studentName = trim(
                            displayValue($appointment['first_name'], '') . ' ' .
                            displayValue($appointment['last_name'], '')
                        );

                        if ($studentName === '') {
                            $studentName = 'Unnamed Student';
                        }
                    ?>

                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="text-sm font-medium text-[#036800]">
                                    <?= e($studentName) ?>
                                </p>

                                <h2 class="mt-1 text-xl font-bold text-slate-900">
                                    <?= e(formatShortDateValue($appointment['appointment_date'])) ?>
                                </h2>

                                <p class="mt-2 text-sm text-slate-500">
                                    <?= e(formatTimeValue($appointment['start_time'])) ?>
                                    -
                                    <?= e(formatTimeValue($appointment['end_time'])) ?>
                                </p>
                            </div>

                            <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-semibold <?= badgeClass($appointment['status']) ?>">
                                <?= e(ucfirst(displayValue($appointment['status'], 'unknown'))) ?>
                            </span>
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Student Details
                                </p>

                                <p class="mt-2 text-sm font-medium text-slate-800">
                                    <?= e(displayValue($appointment['student_number'])) ?>
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    <?= e(displayValue($appointment['course'])) ?>
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    <?= e(displayValue($appointment['email'])) ?>
                                </p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Booked At
                                </p>

                                <p class="mt-2 text-sm font-medium text-slate-800">
                                    <?= e(formatDateTimeValue($appointment['created_at'])) ?>
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 rounded-2xl bg-slate-50 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                Purpose
                            </p>

                            <p class="mt-2 text-sm text-slate-700">
                                <?= e(displayValue($appointment['purpose'], 'No purpose provided')) ?>
                            </p>
                        </div>

                        <div class="mt-5 flex flex-wrap gap-3">
                            <a
                                href="view-appointment.php?appointment_id=<?= e($appointment['appointment_id']) ?>"
                                class="inline-flex items-center justify-center rounded-xl border border-[#036800]/20 px-4 py-2 text-sm font-semibold text-[#036800] transition hover:bg-[#036800]/5"
                            >
                                View Details
                            </a>

                            <?php if ($appointment['status'] === 'pending'): ?>
                                <form method="POST" action="../../app/controllers/updateAppointmentStatusHandler.php">
                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                    <input type="hidden" name="status" value="approved">

                                    <button 
                                        type="submit" 
                                        class="inline-flex items-center justify-center rounded-xl border border-emerald-200 px-4 py-2 text-sm font-semibold text-emerald-600 transition hover:bg-emerald-50"
                                    >
                                        Approve
                                    </button>
                                </form>

                                <form method="POST" action="../../app/controllers/updateAppointmentStatusHandler.php">
                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                    <input type="hidden" name="status" value="cancelled">

                                    <button 
                                        type="submit" 
                                        class="inline-flex items-center justify-center rounded-xl border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                        onclick="return confirm('Cancel this appointment?');"
                                    >
                                        Cancel
                                    </button>
                                </form>
                            <?php elseif ($appointment['status'] === 'approved'): ?>
                                <form method="POST" action="../../app/controllers/updateAppointmentStatusHandler.php">
                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                    <input type="hidden" name="status" value="completed">

                                    <button 
                                        type="submit" 
                                        class="inline-flex items-center justify-center rounded-xl border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-600 transition hover:bg-blue-50"
                                    >
                                        Complete
                                    </button>
                                </form>

                                <form method="POST" action="../../app/controllers/updateAppointmentStatusHandler.php">
                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                    <input type="hidden" name="status" value="cancelled">

                                    <button 
                                        type="submit" 
                                        class="inline-flex items-center justify-center rounded-xl border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                        onclick="return confirm('Cancel this appointment?');"
                                    >
                                        Cancel
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="inline-flex items-center rounded-xl bg-slate-100 px-4 py-2 text-sm font-medium text-slate-400">
                                    No actions
                                </span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>