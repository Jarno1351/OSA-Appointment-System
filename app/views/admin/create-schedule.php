<?php

require_once __DIR__ . '/../../helpers/flash.php';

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

if (!function_exists('old')) {
    function old(string $key, array $old): string
    {
        return e($old[$key] ?? '');
    }
}

$today = date('Y-m-d');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Schedule</title>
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
                            Create Schedule
                        </h1>

                        <p class="mt-3 max-w-2xl text-base leading-7 text-white/85">
                            Set an available OSA clearance appointment date, time range, and slot capacity for students.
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
                            Manage Schedules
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

        <section class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <!-- Form -->
            <div class="lg:col-span-2">
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h2 class="text-lg font-semibold text-slate-900">
                            Schedule Information
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Fill out the schedule details below. Students will only see schedules that are available and not full.
                        </p>
                    </div>

                    <form method="POST" action="../../app/controllers/createScheduleHandler.php" class="p-6 space-y-6">
                        <div>
                            <label for="appointmentDate" class="block text-sm font-semibold text-slate-700 mb-2">
                                Appointment Date
                            </label>

                            <input
                                type="date"
                                id="appointmentDate"
                                name="appointmentDate"
                                min="<?= e($today) ?>"
                                value="<?= old('appointmentDate', $old) ?>"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                required
                            >

                            <p class="mt-2 text-xs text-slate-500">
                                Choose the date when OSA staff will cater clearance appointments.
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
                                    value="<?= old('startTime', $old) ?>"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                    required
                                >
                            </div>

                            <div>
                                <label for="endTime" class="block text-sm font-semibold text-slate-700 mb-2">
                                    End Time
                                </label>

                                <input
                                    type="time"
                                    id="endTime"
                                    name="endTime"
                                    value="<?= old('endTime', $old) ?>"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                    required
                                >
                            </div>
                        </div>

                        <div>
                            <label for="maxSlots" class="block text-sm font-semibold text-slate-700 mb-2">
                                Available Slots
                            </label>

                            <input
                                type="number"
                                id="maxSlots"
                                name="maxSlots"
                                min="1"
                                value="<?= old('maxSlots', $old) ?>"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                placeholder="Example: 50"
                                required
                            >

                            <p class="mt-2 text-xs text-slate-500">
                                This is the maximum number of students OSA will cater for this schedule.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-[#ffc000]/40 bg-[#ffc000]/10 p-4">
                            <div class="flex items-start gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#ffc000] text-black">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 1010 10A10 10 0 0012 2z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-sm font-semibold text-slate-900">
                                        Slot rule reminder
                                    </p>

                                    <p class="mt-1 text-sm leading-6 text-slate-700">
                                        Pending, approved, and completed appointments consume slots. Cancelled appointments free the slot.
                                    </p>
                                </div>
                            </div>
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Create Schedule
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Side Panel -->
            <aside class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Schedule Checklist
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Before creating a schedule, verify these details.
                    </p>

                    <div class="mt-5 space-y-4">
                        <div class="flex gap-3">
                            <div class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#036800]/10 text-[#036800]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-slate-900">Valid date</p>
                                <p class="text-sm text-slate-500">Use a current or upcoming date.</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <div class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#036800]/10 text-[#036800]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-slate-900">Correct time range</p>
                                <p class="text-sm text-slate-500">End time must be later than start time.</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <div class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#036800]/10 text-[#036800]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-slate-900">Slot capacity</p>
                                <p class="text-sm text-slate-500">Set how many students can be handled.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="bg-slate-50 px-6 py-5 border-b border-slate-200">
                        <h2 class="text-lg font-semibold text-slate-900">
                            What happens next?
                        </h2>
                    </div>

                    <div class="p-6 space-y-5">
                        <div class="flex gap-4">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#036800] text-sm font-bold text-white">
                                1
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-slate-900">
                                    Schedule becomes available
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Students can see it if the date is not past and slots are still available.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#036800] text-sm font-bold text-white">
                                2
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-slate-900">
                                    Students submit requests
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    New bookings are saved as pending appointments.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#036800] text-sm font-bold text-white">
                                3
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-slate-900">
                                    Admin reviews appointments
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    You can approve, complete, or cancel appointments from the admin panel.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </section>
    </main>
</body>
</html>