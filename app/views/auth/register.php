<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../helpers/flash.php';

$error = getFlash('error');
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

if (!function_exists('selected')) {
    function selected(string $key, string $value, array $old): string
    {
        return old($key, $old) === $value ? 'selected' : '';
    }
}

if (!function_exists('checked')) {
    function checked(string $key, array $old): string
    {
        return !empty($old[$key]) ? 'checked' : '';
    }
}

$basePath = '/CLEARANCESYSTEM';
$logoPath = $basePath . '/public/assets/images/logo.png';

$colleges = [
    'College of Human Ecology',
    'College of Veterinary Medicine',
    'College of Education',
    'College of Nursing',
    'College of Arts and Sciences',
    'College of Information Sciences and Computing',
    'College of Engineering',
    'College of Forestry and Environmental Sciences',
    'College of Agriculture',
    'College of Business and Management'
];

$yearLevels = [
    '1st Year',
    '2nd Year',
    '3rd Year',
    '4th Year',
    '5th Year'
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | OSA Clearance Appointment System</title>

    <!-- Temporary Tailwind CDN for fast development -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-50">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        <!-- Left Branding Panel -->
        <section class="relative hidden overflow-hidden bg-[#036800] lg:flex lg:flex-col">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute -right-28 -top-28 h-96 w-96 rounded-full bg-[#ffc000]"></div>
                <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-white"></div>
            </div>

            <div class="relative px-10 pt-10 pb-12">
                <a 
                    href="./index.php" 
                    class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2 text-sm font-semibold text-white ring-1 ring-white/20 transition hover:bg-white/15"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Home
                </a>

                <div class="mt-10">
                <div class="mb-8 flex h-20 w-20 items-center justify-center rounded-3xl bg-white/10 ring-1 ring-white/20">
                    <img 
                        src="<?= e($logoPath) ?>" 
                        alt="OSACAS Logo" 
                        class="h-16 w-16 object-contain"
                        onerror="this.style.display='none'"
                    >
                </div>

                <div class="max-w-xl">
                    <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-medium text-white ring-1 ring-white/20">
                        <span class="h-2 w-2 rounded-full bg-[#ffc000]"></span>
                        Office of Student Affairs
                    </p>

                    <h1 class="mt-6 text-4xl font-bold tracking-tight text-white xl:text-5xl">
                        Create your student appointment account.
                    </h1>

                    <p class="mt-5 text-base leading-8 text-white/85">
                        Register once to book OSA clearance schedules, track appointment status, and receive appointment updates.
                    </p>
                </div>

                <div class="mt-10 space-y-4">
                    <div class="rounded-2xl bg-white/10 p-5 ring-1 ring-white/15">
                        <div class="flex items-start gap-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#ffc000] text-sm font-bold text-black">
                                1
                            </div>

                            <div>
                                <p class="font-semibold text-white">Create your account</p>
                                <p class="mt-1 text-sm leading-6 text-white/75">Enter your student and contact information.</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white/10 p-5 ring-1 ring-white/15">
                        <div class="flex items-start gap-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#ffc000] text-sm font-bold text-black">
                                2
                            </div>

                            <div>
                                <p class="font-semibold text-white">Book your schedule</p>
                                <p class="mt-1 text-sm leading-6 text-white/75">Choose an available OSA clearance appointment slot.</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white/10 p-5 ring-1 ring-white/15">
                        <div class="flex items-start gap-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#ffc000] text-sm font-bold text-black">
                                3
                            </div>

                            <div>
                                <p class="font-semibold text-white">Track your request</p>
                                <p class="mt-1 text-sm leading-6 text-white/75">Monitor if your appointment is pending, approved, completed, or cancelled.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Register Panel -->
        <section class="relative flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
            <!-- Mobile Back Button -->
            <a 
                href="./index.php" 
                class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 lg:hidden"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back
            </a>

            <div class="w-full max-w-2xl">
                <div class="mb-8 text-center">
                    <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-[#036800]/10">
                        <img 
                            src="<?= e($logoPath) ?>" 
                            alt="OSACAS Logo" 
                            class="h-16 w-16 object-contain"
                            onerror="this.style.display='none'"
                        >
                    </div>

                    <p class="text-sm font-bold uppercase tracking-wide text-[#036800]">
                        OSA Clearance Appointment System
                    </p>

                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">
                        Create Account
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Fill out your student information to get started.
                    </p>
                </div>

                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 bg-slate-50/70 px-6 py-5">
                        <h3 class="text-lg font-semibold text-slate-900">
                            Student Registration
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Use accurate information because this will be connected to your clearance appointments.
                        </p>
                    </div>

                    <div class="p-6">
                        <?php if (!empty($error)): ?>
                            <div class="mb-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                                </svg>

                                <p class="text-sm font-medium">
                                    <?= e($error) ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="../app/controllers/registerHandler.php" class="space-y-6">
                            <!-- Student Information -->
                            <div>
                                <div class="mb-4 flex items-center gap-3">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#036800]/10 text-[#036800]">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                                        </svg>
                                    </div>

                                    <div>
                                        <h4 class="font-semibold text-slate-900">Student Information</h4>
                                        <p class="text-sm text-slate-500">Basic academic identity details.</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                    <div>
                                        <label for="idNumber" class="mb-2 block text-sm font-semibold text-slate-700">
                                            ID Number
                                        </label>

                                        <input
                                            id="idNumber"
                                            name="idNumber"
                                            type="text"
                                            value="<?= old('idNumber', $old) ?>"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                            placeholder="Enter your ID number"
                                            required
                                        >
                                    </div>

                                    <div>
                                        <label for="college" class="mb-2 block text-sm font-semibold text-slate-700">
                                            College
                                        </label>

                                        <select
                                            id="college"
                                            name="college"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                            required
                                        >
                                            <option value="" <?= selected('college', '', $old) ?>>Select your college</option>
                                            <?php foreach ($colleges as $college): ?>
                                                <option value="<?= e($college) ?>" <?= selected('college', $college, $old) ?>>
                                                    <?= e($college) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="course" class="mb-2 block text-sm font-semibold text-slate-700">
                                            Course
                                        </label>

                                        <input
                                            id="course"
                                            name="course"
                                            type="text"
                                            value="<?= old('course', $old) ?>"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                            placeholder="Enter your course"
                                            required
                                        >
                                    </div>

                                    <div>
                                        <label for="yearLevel" class="mb-2 block text-sm font-semibold text-slate-700">
                                            Year Level
                                        </label>

                                        <select
                                            id="yearLevel"
                                            name="yearLevel"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                            required
                                        >
                                            <option value="" <?= selected('yearLevel', '', $old) ?>>Select your year level</option>
                                            <?php foreach ($yearLevels as $yearLevel): ?>
                                                <option value="<?= e($yearLevel) ?>" <?= selected('yearLevel', $yearLevel, $old) ?>>
                                                    <?= e($yearLevel) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-slate-200 pt-6">
                                <div class="mb-4 flex items-center gap-3">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#036800]/10 text-[#036800]">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <h4 class="font-semibold text-slate-900">Personal Information</h4>
                                        <p class="text-sm text-slate-500">Your registered student name.</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                                    <div>
                                        <label for="firstName" class="mb-2 block text-sm font-semibold text-slate-700">
                                            First Name
                                        </label>

                                        <input
                                            id="firstName"
                                            name="firstName"
                                            type="text"
                                            value="<?= old('firstName', $old) ?>"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                            placeholder="John"
                                            required
                                        >
                                    </div>

                                    <div>
                                        <label for="middleName" class="mb-2 block text-sm font-semibold text-slate-700">
                                            Middle Name <span class="font-normal text-slate-400">(Optional)</span>
                                        </label>

                                        <input
                                            id="middleName"
                                            name="middleName"
                                            type="text"
                                            value="<?= old('middleName', $old) ?>"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                            placeholder="M."
                                        >
                                    </div>

                                    <div>
                                        <label for="lastName" class="mb-2 block text-sm font-semibold text-slate-700">
                                            Last Name
                                        </label>

                                        <input
                                            id="lastName"
                                            name="lastName"
                                            type="text"
                                            value="<?= old('lastName', $old) ?>"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                            placeholder="Doe"
                                            required
                                        >
                                    </div>
                                </div>
                            </div>

                            <!-- Account Information -->
                            <div class="border-t border-slate-200 pt-6">
                                <div class="mb-4 flex items-center gap-3">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#036800]/10 text-[#036800]">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <h4 class="font-semibold text-slate-900">Account Information</h4>
                                        <p class="text-sm text-slate-500">Login credentials for your account.</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                    <div>
                                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                            Email Address
                                        </label>

                                        <input
                                            id="email"
                                            name="email"
                                            type="email"
                                            value="<?= old('email', $old) ?>"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                            placeholder="you@example.com"
                                            required
                                        >
                                    </div>

                                    <div>
                                        <label for="username" class="mb-2 block text-sm font-semibold text-slate-700">
                                            Username
                                        </label>

                                        <input
                                            id="username"
                                            name="username"
                                            type="text"
                                            value="<?= old('username', $old) ?>"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                            placeholder="Choose a username"
                                            required
                                        >
                                    </div>

                                    <div>
                                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                                            Password
                                        </label>

                                        <input
                                            id="password"
                                            name="password"
                                            type="password"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                            placeholder="Enter your password"
                                            required
                                        >
                                    </div>

                                    <div>
                                        <label for="confirmPassword" class="mb-2 block text-sm font-semibold text-slate-700">
                                            Confirm Password
                                        </label>

                                        <input
                                            id="confirmPassword"
                                            name="confirmPassword"
                                            type="password"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                            placeholder="Confirm your password"
                                            required
                                        >
                                    </div>
                                </div>
                            </div>

                            <!-- Data Privacy Checkbox -->
                            <div class="rounded-2xl border border-[#ffc000]/40 bg-[#ffc000]/10 p-4">
                                <div class="flex items-start gap-3">
                                    <input
                                        id="dataPrivacy"
                                        name="dataPrivacy"
                                        type="checkbox"
                                        value="1"
                                        <?= checked('dataPrivacy', $old) ?>
                                        class="mt-1 h-4 w-4 rounded border-slate-300 text-[#036800] focus:ring-[#036800]"
                                        required
                                    >

                                    <label for="dataPrivacy" class="cursor-pointer text-sm leading-6 text-slate-700">
                                        I agree to the
                                        <span class="font-semibold text-[#036800]">Data Privacy Policy</span>
                                        and consent to the collection and processing of my personal information.
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#036800] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#025600] focus:outline-none focus:ring-4 focus:ring-[#036800]/20"
                            >
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-4-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0" />
                                </svg>
                                Create Account
                            </button>
                        </form>

                        <div class="mt-6 text-center">
                            <p class="text-sm text-slate-600">
                                Already have an account?
                                <a href="./login.php" class="font-semibold text-[#036800] hover:underline">
                                    Sign in
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <p class="mt-6 text-center text-xs text-slate-500">
                    © <?= date('Y') ?> OSA Clearance Appointment System
                </p>
            </div>
        </section>
    </div>
</body>
</html>