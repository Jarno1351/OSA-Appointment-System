<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/flash.php';

$appointmentId = (int) ($_GET['appointment_id'] ?? 0);

$error = getFlash('error');
$success = getFlash('success');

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

        return date('F j, Y h:i A', strtotime($dateTime));
    }
}

if (!function_exists('statusBadgeClass')) {
    function statusBadgeClass($status): string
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
            'pending' => 'This appointment is waiting for admin approval.',
            'approved' => 'This appointment has been approved and is ready for processing.',
            'completed' => 'This appointment has already been completed.',
            'cancelled' => 'This appointment has been cancelled.',
            default => 'No status description available.'
        };
    }
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            a.appointment_id,
            a.purpose,
            a.status,
            a.created_at,
            a.schedule_id,

            s.appointment_date,
            s.start_time,
            s.end_time,
            s.max_slots,
            s.status AS schedule_status,

            u.user_id,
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
        JOIN schedules s ON a.schedule_id = s.schedule_id
        JOIN users u ON a.user_id = u.user_id
        LEFT JOIN student_profiles sp ON u.user_id = sp.user_id
        WHERE a.appointment_id = :appointment_id
        LIMIT 1
    ");

    $stmt->execute([
        ':appointment_id' => $appointmentId
    ]);

    $appointment = $stmt->fetch();

} catch (Exception $e) {
    $appointment = null;
}

$fullName = '';

if ($appointment) {
    $fullName = trim(
        displayValue($appointment['first_name'], '') . ' ' .
        displayValue($appointment['middle_name'], '') . ' ' .
        displayValue($appointment['last_name'], '')
    );

    if ($fullName === '') {
        $fullName = displayValue($appointment['username'], 'Student');
    }
}

$initial = $fullName !== '' ? strtoupper(substr($fullName, 0, 1)) : 'S';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment Details</title>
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
                            Appointment Details
                        </h1>

                        <p class="mt-3 max-w-2xl text-base leading-7 text-white/85">
                            Review the student’s appointment information and update its status based on the clearance process.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
                        <a 
                            href="appointments.php" 
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#ffc000] px-5 py-3 text-sm font-semibold text-black shadow-sm transition hover:bg-[#e6ad00]"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 012-2z" />
                            </svg>
                            Back to Appointments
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

        <?php if (!$appointment): ?>
            <!-- Empty State -->
            <section class="rounded-3xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-slate-100">
                    <svg class="h-10 w-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 012-2z" />
                    </svg>
                </div>

                <h2 class="mt-5 text-xl font-bold text-slate-900">
                    Appointment not found
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    The selected appointment does not exist or may have been removed.
                </p>

                <a 
                    href="appointments.php" 
                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-[#036800] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#025600]"
                >
                    Return to Appointments
                </a>
            </section>
        <?php else: ?>
            <section class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <!-- Left Panel -->
                <aside class="space-y-6">
                    <!-- Student Summary -->
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col items-center text-center">
                            <div class="flex h-24 w-24 items-center justify-center rounded-3xl bg-[#036800] text-3xl font-bold text-white shadow-sm">
                                <?= e($initial) ?>
                            </div>

                            <h2 class="mt-4 text-xl font-bold text-slate-900">
                                <?= e($fullName) ?>
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                <?= e(displayValue($appointment['student_number'], 'No student number')) ?>
                            </p>

                            <div class="mt-4 inline-flex items-center rounded-full bg-[#036800]/10 px-3 py-1 text-sm font-semibold text-[#036800]">
                                Student
                            </div>
                        </div>

                        <div class="mt-6 space-y-3">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Email</p>
                                <p class="mt-2 break-all text-sm font-medium text-slate-800">
                                    <?= e(displayValue($appointment['email'])) ?>
                                </p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Course</p>
                                <p class="mt-2 text-sm font-medium text-slate-800">
                                    <?= e(displayValue($appointment['course'])) ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Status Actions -->
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">
                                    Appointment Actions
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    Update the current appointment status.
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 rounded-2xl bg-slate-50 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                Current Status
                            </p>

                            <div class="mt-3">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold <?= statusBadgeClass($appointment['status']) ?>">
                                    <?= e(ucfirst(displayValue($appointment['status'], 'unknown'))) ?>
                                </span>
                            </div>

                            <p class="mt-3 text-sm leading-6 text-slate-600">
                                <?= e(statusDescription($appointment['status'])) ?>
                            </p>
                        </div>

                        <div class="mt-5 space-y-3">
                            <?php if ($appointment['status'] === 'pending'): ?>
                                <form method="POST" action="../../app/controllers/updateAppointmentStatusHandler.php">
                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                    <input type="hidden" name="status" value="approved">

                                    <button
                                        type="submit"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700"
                                    >
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Approve Appointment
                                    </button>
                                </form>

                                <form method="POST" action="../../app/controllers/updateAppointmentStatusHandler.php">
                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                    <input type="hidden" name="status" value="cancelled">

                                    <button
                                        type="submit"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 px-4 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                        onclick="return confirm('Cancel this appointment?');"
                                    >
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        Cancel Appointment
                                    </button>
                                </form>
                            <?php elseif ($appointment['status'] === 'approved'): ?>
                                <form method="POST" action="../../app/controllers/updateAppointmentStatusHandler.php">
                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                    <input type="hidden" name="status" value="completed">

                                    <button
                                        type="submit"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                                    >
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Mark as Completed
                                    </button>
                                </form>

                                <form method="POST" action="../../app/controllers/updateAppointmentStatusHandler.php">
                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                    <input type="hidden" name="status" value="cancelled">

                                    <button
                                        type="submit"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 px-4 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                        onclick="return confirm('Cancel this appointment?');"
                                    >
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        Cancel Appointment
                                    </button>
                                </form>
                            <?php elseif ($appointment['status'] === 'completed'): ?>
                                <div class="rounded-2xl border border-blue-200 bg-blue-50 p-4 text-sm leading-6 text-blue-700">
                                    This appointment has already been completed. No further status actions are available.
                                </div>
                            <?php elseif ($appointment['status'] === 'cancelled'): ?>
                                <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm leading-6 text-red-700">
                                    This appointment has been cancelled. No further status actions are available.
                                </div>
                            <?php else: ?>
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm leading-6 text-slate-700">
                                    No available actions for this appointment.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </aside>

                <!-- Details -->
                <section class="space-y-8 lg:col-span-2">
                    <!-- Appointment Info -->
                    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-200 bg-slate-50/70 px-6 py-5">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <p class="text-sm font-medium text-[#036800]">
                                        <?= e(formatShortDateValue($appointment['appointment_date'])) ?>
                                    </p>

                                    <h2 class="mt-1 text-2xl font-bold text-slate-900">
                                        Appointment Information
                                    </h2>

                                    <p class="mt-2 text-sm text-slate-500">
                                        Schedule and booking details for this appointment.
                                    </p>
                                </div>

                                <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-semibold <?= statusBadgeClass($appointment['status']) ?>">
                                    <?= e(ucfirst(displayValue($appointment['status'], 'unknown'))) ?>
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 p-6 md:grid-cols-2">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Appointment Date
                                </p>

                                <p class="mt-2 font-semibold text-slate-900">
                                    <?= e(formatDateValue($appointment['appointment_date'])) ?>
                                </p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Appointment Time
                                </p>

                                <p class="mt-2 font-semibold text-slate-900">
                                    <?= e(formatTimeValue($appointment['start_time'])) ?>
                                    -
                                    <?= e(formatTimeValue($appointment['end_time'])) ?>
                                </p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Schedule Status
                                </p>

                                <p class="mt-2 font-semibold text-slate-900">
                                    <?= e(ucfirst(displayValue($appointment['schedule_status']))) ?>
                                </p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Date Booked
                                </p>

                                <p class="mt-2 font-semibold text-slate-900">
                                    <?= e(formatDateTimeValue($appointment['created_at'])) ?>
                                </p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4 md:col-span-2">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Purpose
                                </p>

                                <p class="mt-2 text-sm leading-6 text-slate-800">
                                    <?= e(displayValue($appointment['purpose'], 'No purpose provided')) ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Student Info -->
                    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-200 bg-slate-50/70 px-6 py-5">
                            <h2 class="text-2xl font-bold text-slate-900">
                                Student Information
                            </h2>

                            <p class="mt-2 text-sm text-slate-500">
                                Registered student profile details connected to this appointment.
                            </p>
                        </div>

                        <div class="divide-y divide-slate-100">
                            <div class="grid grid-cols-1 gap-4 p-6 md:grid-cols-2">
                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Student Number
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($appointment['student_number'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Email Address
                                    </p>

                                    <p class="mt-2 break-all font-semibold text-slate-900">
                                        <?= e(displayValue($appointment['email'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        First Name
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($appointment['first_name'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Middle Name
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($appointment['middle_name'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Last Name
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($appointment['last_name'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Username
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($appointment['username'])) ?>
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 p-6 md:grid-cols-3">
                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        College
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($appointment['college'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Course
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($appointment['course'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Year Level
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($appointment['year_level'])) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>