<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/redirect.php';
require_once __DIR__ . '/../helpers/flash.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../public/login.php');
}

$emailOrUsername = trim($_POST['emailOrUsername'] ?? '');
$password = $_POST['password'] ?? '';

$_SESSION['old'] = [
    'emailOrUsername' => $emailOrUsername
];

function failLogin(string $message): void
{
    setFlash('error', $message);
    redirect('../../public/login.php');
}

if ($emailOrUsername === '' || $password === '') {
    failLogin('Please enter your username/email and password.');
}

try {
    $stmt = $pdo->prepare("
    SELECT 
        user_id,
        role_id,
        username,
        email,
        password_hash,
        is_active
    FROM users
    WHERE email = :email OR username = :username
    LIMIT 1
    ");

    $stmt->execute([
        ':email' => $emailOrUsername,
        ':username' => $emailOrUsername
    ]);

    $user = $stmt->fetch();

    if (!$user) {
        failLogin('Invalid credentials.');
    }

    if ((int) $user['is_active'] !== 1) {
        failLogin('Your account is currently disabled.');
    }

    if (!password_verify($password, $user['password_hash'])) {
        failLogin('Invalid credentials.');
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['role_id'] = $user['role_id'];
    $_SESSION['username'] = $user['username'];

    unset($_SESSION['old']);

    if ((int) $user['role_id'] === 1) {
        redirect('../../public/admin/dashboard.php');
    }

    if ((int) $user['role_id'] === 2) {
        redirect('../../public/student/dashboard.php');
    }

    failLogin('Invalid user role.');

} catch (Exception $e) {
    failLogin('Something went wrong while logging in.');
}