<?php

$basePath = '/CLEARANCESYSTEM';

$isLoggedIn = isset($_SESSION['user_id']);
$roleId = $_SESSION['role_id'] ?? null;

$dashboardLink = $basePath . '/public/login.php';

if ($isLoggedIn && (int) $roleId === 1) {
    $dashboardLink = $basePath . '/public/admin/dashboard.php';
}

if ($isLoggedIn && (int) $roleId === 2) {
    $dashboardLink = $basePath . '/public/student/dashboard.php';
}

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$logoPath = $basePath . '/public/assets/images/logo.png';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSA Clearance Appointment System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-900">
    <div class="min-h-screen">
        <!-- Top Navigation -->
        <nav class="sticky top-0 z-50 border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <a href="<?= e($basePath . '/public/index.php') ?>" class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#036800]/10">
                            <img 
                                src="<?= e($logoPath) ?>" 
                                alt="OSACAS Logo" 
                                class="h-9 w-9 object-contain"
                                onerror="this.style.display='none'"
                            >
                        </div>

                        <div class="flex flex-col leading-tight">
                            <span class="text-sm font-bold tracking-tight text-[#036800]">
                                OSA Clearance
                            </span>
                            <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Appointment System
                            </span>
                        </div>
                    </a>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <?php if ($isLoggedIn): ?>
                            <a 
                                href="<?= e($dashboardLink) ?>" 
                                class="hidden rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 sm:inline-flex"
                            >
                                Dashboard
                            </a>

                            <a 
                                href="<?= e($basePath . '/app/controllers/logoutHandler.php') ?>" 
                                class="inline-flex items-center justify-center rounded-xl border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                            >
                                Logout
                            </a>
                        <?php else: ?>
                            <a 
                                href="<?= e($basePath . '/public/login.php') ?>" 
                                class="hidden rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 sm:inline-flex"
                            >
                                Login
                            </a>

                            <a 
                                href="<?= e($basePath . '/public/register.php') ?>" 
                                class="inline-flex items-center justify-center rounded-xl bg-[#036800] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#025600]"
                            >
                                Sign Up
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-[#036800]">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute -right-28 -top-28 h-96 w-96 rounded-full bg-[#ffc000]"></div>
                <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-white"></div>
            </div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
                <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-medium text-white ring-1 ring-white/20">
                            <span class="h-2 w-2 rounded-full bg-[#ffc000]"></span>
                            Office of Student Affairs
                        </div>

                        <h1 class="mt-6 text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl">
                            Clearance appointments made simple.
                        </h1>

                        <p class="mt-6 max-w-xl text-base leading-8 text-white/85 sm:text-lg">
                            The OSA Clearance Appointment System helps students book clearance schedules while allowing staff to manage slots, approve requests, and track appointment status in one place.
                        </p>

                        <div class="mt-8 flex flex-col gap-4 sm:flex-row">
                            <?php if ($isLoggedIn): ?>
                                <a
                                    href="<?= e($dashboardLink) ?>"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#ffc000] px-6 py-3 text-sm font-bold text-black shadow-sm transition hover:bg-[#e6ad00]"
                                >
                                    Go to Dashboard
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            <?php else: ?>
                                <a
                                    href="<?= e($basePath . '/public/register.php') ?>"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#ffc000] px-6 py-3 text-sm font-bold text-black shadow-sm transition hover:bg-[#e6ad00]"
                                >
                                    Get Started
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>

                                <a
                                    href="<?= e($basePath . '/public/login.php') ?>"
                                    class="inline-flex items-center justify-center rounded-xl bg-white/10 px-6 py-3 text-sm font-bold text-white ring-1 ring-white/25 transition hover:bg-white/15"
                                >
                                    Login
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="lg:flex lg:justify-end">
                        <div class="w-full max-w-md rounded-3xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur">
                            <div class="rounded-3xl bg-white p-6">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#036800]/10">
                                        <img 
                                            src="<?= e($logoPath) ?>" 
                                            alt="OSACAS Logo" 
                                            class="h-12 w-12 object-contain"
                                            onerror="this.style.display='none'"
                                        >
                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-[#036800]">
                                            OSACAS
                                        </p>
                                        <h2 class="text-xl font-bold text-slate-900">
                                            Appointment Portal
                                        </h2>
                                    </div>
                                </div>

                                <div class="mt-6 space-y-4">
                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-semibold text-slate-700">Schedule Status</p>
                                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                                Available
                                            </span>
                                        </div>

                                        <p class="mt-3 text-2xl font-bold text-slate-900">
                                            OSA Clearance
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500">
                                            Book, review, approve, and complete appointments.
                                        </p>
                                    </div>

                                    <div class="grid grid-cols-3 gap-3">
                                        <div class="rounded-2xl bg-[#036800]/10 p-4 text-center">
                                            <p class="text-2xl font-bold text-[#036800]">1</p>
                                            <p class="mt-1 text-xs font-medium text-slate-600">Create</p>
                                        </div>

                                        <div class="rounded-2xl bg-[#ffc000]/20 p-4 text-center">
                                            <p class="text-2xl font-bold text-slate-900">2</p>
                                            <p class="mt-1 text-xs font-medium text-slate-600">Book</p>
                                        </div>

                                        <div class="rounded-2xl bg-blue-50 p-4 text-center">
                                            <p class="text-2xl font-bold text-blue-700">3</p>
                                            <p class="mt-1 text-xs font-medium text-slate-600">Track</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <div class="mb-12 text-center">
                <p class="text-sm font-bold uppercase tracking-wide text-[#036800]">
                    System Features
                </p>

                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                    Built for students and OSA staff
                </h2>

                <p class="mx-auto mt-4 max-w-2xl text-base leading-7 text-slate-600">
                    A focused appointment system designed to make clearance scheduling easier, more organized, and easier to monitor.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div class="group rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#036800]/10 text-[#036800]">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                stroke-width="2" 
                                d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"
                            />
                        </svg>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-900">
                        Easy Scheduling
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Students can view available OSA clearance schedules and book appointments quickly.
                    </p>
                </div>

                <div class="group rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#ffc000]/20 text-[#036800]">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                stroke-width="2" 
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-900">
                        Slot Management
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        The system tracks maximum slots and prevents overbooking for each appointment schedule.
                    </p>
                </div>

                <div class="group rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-700">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                stroke-width="2" 
                                d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m8-6a4 4 0 11-8 0 4 4 0 018 0z"
                            />
                        </svg>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-900">
                        Student Management
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Admins can view students who booked accepted appointments under each schedule.
                    </p>
                </div>

                <div class="group rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                stroke-width="2" 
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-900">
                        Status Tracking
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Students and admins can track appointments as pending, approved, completed, or cancelled.
                    </p>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section class="border-y border-slate-200 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-3 lg:items-start">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-wide text-[#036800]">
                            How It Works
                        </p>

                        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">
                            A simple clearance appointment flow
                        </h2>

                        <p class="mt-4 text-base leading-7 text-slate-600">
                            The system follows a clear process from schedule creation to appointment completion.
                        </p>
                    </div>

                    <div class="space-y-5 lg:col-span-2">
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                            <div class="flex gap-5">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#036800] text-sm font-bold text-white">
                                    1
                                </div>

                                <div>
                                    <h3 class="text-lg font-bold text-slate-900">
                                        Admin creates schedule
                                    </h3>

                                    <p class="mt-2 text-sm leading-6 text-slate-600">
                                        OSA staff creates available dates, times, and slot limits for clearance appointments.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                            <div class="flex gap-5">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#036800] text-sm font-bold text-white">
                                    2
                                </div>

                                <div>
                                    <h3 class="text-lg font-bold text-slate-900">
                                        Student books appointment
                                    </h3>

                                    <p class="mt-2 text-sm leading-6 text-slate-600">
                                        Students choose an available schedule and submit their appointment request.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                            <div class="flex gap-5">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#036800] text-sm font-bold text-white">
                                    3
                                </div>

                                <div>
                                    <h3 class="text-lg font-bold text-slate-900">
                                        Admin reviews status
                                    </h3>

                                    <p class="mt-2 text-sm leading-6 text-slate-600">
                                        Admin approves, completes, cancels, or closes schedules depending on the clearance process.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="overflow-hidden rounded-3xl bg-[#036800] shadow-sm">
                <div class="relative px-6 py-12 sm:px-10 lg:px-12">
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#ffc000]"></div>
                        <div class="absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-white"></div>
                    </div>

                    <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h2 class="text-3xl font-bold tracking-tight text-white">
                                Ready to manage your clearance appointment?
                            </h2>

                            <p class="mt-3 max-w-2xl text-sm leading-6 text-white/80">
                                Use the system to book your schedule or manage appointment requests through the correct dashboard.
                            </p>
                        </div>

                        <?php if ($isLoggedIn): ?>
                            <a
                                href="<?= e($dashboardLink) ?>"
                                class="inline-flex items-center justify-center rounded-xl bg-[#ffc000] px-6 py-3 text-sm font-bold text-black shadow-sm transition hover:bg-[#e6ad00]"
                            >
                                Open Dashboard
                            </a>
                        <?php else: ?>
                            <div class="flex flex-col gap-3 sm:flex-row">
                                <a
                                    href="<?= e($basePath . '/public/register.php') ?>"
                                    class="inline-flex items-center justify-center rounded-xl bg-[#ffc000] px-6 py-3 text-sm font-bold text-black shadow-sm transition hover:bg-[#e6ad00]"
                                >
                                    Create Account
                                </a>

                                <a
                                    href="<?= e($basePath . '/public/login.php') ?>"
                                    class="inline-flex items-center justify-center rounded-xl bg-white/10 px-6 py-3 text-sm font-bold text-white ring-1 ring-white/25 transition hover:bg-white/15"
                                >
                                    Login
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-slate-200 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col items-center justify-between gap-4 text-center sm:flex-row sm:text-left">
                    <div class="flex items-center gap-3">
                        <img 
                            src="<?= e($logoPath) ?>" 
                            alt="OSACAS Logo" 
                            class="h-9 w-9 object-contain"
                            onerror="this.style.display='none'"
                        >

                        <div>
                            <p class="text-sm font-bold text-[#036800]">
                                OSA Clearance Appointment System
                            </p>

                            <p class="text-xs text-slate-500">
                                Office of Student Affairs
                            </p>
                        </div>
                    </div>

                    <p class="text-sm text-slate-500">
                        © <?= date('Y') ?> OSA Clearance Appointment System. All rights reserved.
                    </p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>