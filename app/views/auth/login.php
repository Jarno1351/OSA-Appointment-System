<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

$basePath = '/CLEARANCESYSTEM';
$logoPath = $basePath . '/public/assets/images/logo.png';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | OSA Clearance Appointment System</title>

    <!-- Temporary Tailwind CDN for fast development -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-50">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        <!-- Left Branding Panel -->
        <section class="relative hidden overflow-hidden bg-[#036800] lg:flex lg:flex-col lg:justify-between">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute -right-28 -top-28 h-96 w-96 rounded-full bg-[#ffc000]"></div>
                <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-white"></div>
            </div>

            <div class="relative p-10">
                <a 
                    href="./index.php" 
                    class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2 text-sm font-semibold text-white ring-1 ring-white/20 transition hover:bg-white/15"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Home
                </a>
            </div>

            <div class="relative px-10 pb-16">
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
                        Welcome back to your clearance appointment portal.
                    </h1>

                    <p class="mt-5 text-base leading-8 text-white/85">
                        Sign in to book appointments, track clearance requests, and manage OSA schedules through the correct dashboard.
                    </p>
                </div>

                <div class="mt-10 grid grid-cols-3 gap-4">
                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                        <p class="text-2xl font-bold text-white">1</p>
                        <p class="mt-1 text-xs font-medium text-white/75">Login</p>
                    </div>

                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                        <p class="text-2xl font-bold text-[#ffc000]">2</p>
                        <p class="mt-1 text-xs font-medium text-white/75">Book</p>
                    </div>

                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                        <p class="text-2xl font-bold text-white">3</p>
                        <p class="mt-1 text-xs font-medium text-white/75">Track</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Login Panel -->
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

            <div class="w-full max-w-md">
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
                        Welcome Back
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Sign in using your registered username or email.
                    </p>
                </div>

                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 bg-slate-50/70 px-6 py-5">
                        <h3 class="text-lg font-semibold text-slate-900">
                            Account Login
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Enter your credentials to continue.
                        </p>
                    </div>

                    <div class="p-6">
                        <?php if (!empty($success)): ?>
                            <div class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>

                                <p class="text-sm font-medium">
                                    <?= e($success) ?>
                                </p>
                            </div>
                        <?php endif; ?>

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

                        <form method="POST" action="../app/controllers/loginHandler.php" class="space-y-5">
                            <!-- Username or Email -->
                            <div>
                                <label for="emailOrUsername" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Username or Email
                                </label>

                                <div class="relative">
                                    <svg 
                                        class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path 
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                        />
                                    </svg>

                                    <input
                                        id="emailOrUsername"
                                        name="emailOrUsername"
                                        type="text"
                                        value="<?= old('emailOrUsername', $old) ?>"
                                        class="w-full rounded-xl border border-slate-300 bg-white py-3 pl-12 pr-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                        placeholder="Enter your username or email"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Password
                                </label>

                                <div class="relative">
                                    <svg 
                                        class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path 
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                        />
                                    </svg>

                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        class="w-full rounded-xl border border-slate-300 bg-white py-3 pl-12 pr-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#036800] focus:ring-4 focus:ring-[#036800]/10"
                                        placeholder="Enter your password"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- Submit -->
                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#036800] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#025600] focus:outline-none focus:ring-4 focus:ring-[#036800]/20"
                            >
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14" />
                                </svg>
                                Sign In
                            </button>
                        </form>

                        <!-- Admin note -->
                        <div class="mt-5 rounded-2xl border border-[#ffc000]/40 bg-[#ffc000]/10 p-4">
                            <div class="flex items-start gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#ffc000] text-black">
                                    <svg 
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path 
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 2l7 4v6c0 5-3.5 9.5-7 10-3.5-.5-7-5-7-10V6l7-4z"
                                        />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-sm font-semibold text-slate-900">
                                        Admin Access
                                    </p>

                                    <p class="mt-1 text-sm leading-6 text-slate-700">
                                        Admins can sign in using their assigned administrator account.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 text-center">
                            <p class="text-sm text-slate-600">
                                Don’t have an account?
                                <a href="./register.php" class="font-semibold text-[#036800] hover:underline">
                                    Sign up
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