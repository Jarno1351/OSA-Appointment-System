<?php

require_once __DIR__ . '/../../config/database.php';

$userId = (int) ($_SESSION['user_id'] ?? 0);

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

if (!function_exists('formatDateTimeValue')) {
    function formatDateTimeValue($dateTime): string
    {
        if (empty($dateTime)) {
            return 'N/A';
        }

        return date('F j, Y h:i A', strtotime($dateTime));
    }
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            u.user_id,
            u.username,
            u.email,
            u.created_at,
            sp.student_number,
            sp.first_name,
            sp.middle_name,
            sp.last_name,
            sp.college,
            sp.course,
            sp.year_level
        FROM users u
        LEFT JOIN student_profiles sp ON u.user_id = sp.user_id
        WHERE u.user_id = :user_id
        LIMIT 1
    ");

    $stmt->execute([
        ':user_id' => $userId
    ]);

    $student = $stmt->fetch();

} catch (Exception $e) {
    $student = null;
}

$fullName = '';

if ($student) {
    $fullName = trim(
        displayValue($student['first_name'], '') . ' ' .
        displayValue($student['middle_name'], '') . ' ' .
        displayValue($student['last_name'], '')
    );

    if ($fullName === '') {
        $fullName = displayValue($student['username'], 'Student');
    }
}

$initial = $fullName !== '' ? strtoupper(substr($fullName, 0, 1)) : 'S';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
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
                            My Profile
                        </h1>

                        <p class="mt-3 max-w-2xl text-base leading-7 text-white/85">
                            View your registered student information and account details connected to your clearance appointments.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
                        <a 
                            href="dashboard.php" 
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#ffc000] px-5 py-3 text-sm font-semibold text-black shadow-sm transition hover:bg-[#e6ad00]"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10" />
                            </svg>
                            Dashboard
                        </a>

                        <a 
                            href="my-appointments.php" 
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 px-5 py-3 text-sm font-semibold text-white ring-1 ring-white/25 transition hover:bg-white/15"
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

        <?php if (!$student): ?>
            <section class="rounded-3xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-slate-100">
                    <svg class="h-10 w-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 14a4 4 0 10-8 0m8 0a6 6 0 01-12 0m12 0h2a2 2 0 012 2v3H4v-3a2 2 0 012-2h2" />
                    </svg>
                </div>

                <h2 class="mt-5 text-xl font-bold text-slate-900">
                    Profile not found
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    Your student profile information could not be loaded.
                </p>

                <a 
                    href="dashboard.php" 
                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-[#036800] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#025600]"
                >
                    Return to Dashboard
                </a>
            </section>
        <?php else: ?>
            <section class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <!-- Profile Summary -->
                <aside class="space-y-6">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col items-center text-center">
                            <div class="flex h-24 w-24 items-center justify-center rounded-3xl bg-[#036800] text-3xl font-bold text-white shadow-sm">
                                <?= e($initial) ?>
                            </div>

                            <h2 class="mt-4 text-xl font-bold text-slate-900">
                                <?= e($fullName) ?>
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                <?= e(displayValue($student['student_number'], 'No student number')) ?>
                            </p>

                            <div class="mt-4 inline-flex items-center rounded-full bg-[#036800]/10 px-3 py-1 text-sm font-semibold text-[#036800]">
                                Student Account
                            </div>
                        </div>

                        <div class="mt-6 space-y-3">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Username
                                </p>

                                <p class="mt-2 text-sm font-semibold text-slate-800">
                                    <?= e(displayValue($student['username'])) ?>
                                </p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Email Address
                                </p>

                                <p class="mt-2 break-all text-sm font-semibold text-slate-800">
                                    <?= e(displayValue($student['email'])) ?>
                                </p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Account Created
                                </p>

                                <p class="mt-2 text-sm font-semibold text-slate-800">
                                    <?= e(formatDateTimeValue($student['created_at'])) ?>
                                </p>
                            </div>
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
                                    Need to update?
                                </h2>
                            </div>

                            <p class="mt-4 text-sm leading-6 text-slate-700">
                                Please contact the OSA staff or system administrator if your student information is incorrect.
                            </p>
                        </div>
                    </div>
                </aside>

                <!-- Profile Details -->
                <section class="space-y-8 lg:col-span-2">
                    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-200 bg-slate-50/70 px-6 py-5">
                            <h2 class="text-2xl font-bold text-slate-900">
                                Student Information
                            </h2>

                            <p class="mt-2 text-sm text-slate-500">
                                Personal and academic information registered in the clearance appointment system.
                            </p>
                        </div>

                        <div class="divide-y divide-slate-100">
                            <div class="grid grid-cols-1 gap-4 p-6 md:grid-cols-2">
                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Student Number
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($student['student_number'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Username
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($student['username'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        First Name
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($student['first_name'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Middle Name
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($student['middle_name'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Last Name
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($student['last_name'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Email Address
                                    </p>

                                    <p class="mt-2 break-all font-semibold text-slate-900">
                                        <?= e(displayValue($student['email'])) ?>
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 p-6 md:grid-cols-3">
                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        College
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($student['college'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Course
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($student['course'])) ?>
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                                        Year Level
                                    </p>

                                    <p class="mt-2 font-semibold text-slate-900">
                                        <?= e(displayValue($student['year_level'])) ?>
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