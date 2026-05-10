<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/redirect.php';
require_once __DIR__ . '/../helpers/flash.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../public/register.php');
}

$idNumber = trim($_POST['idNumber'] ?? '');
$firstName = trim($_POST['firstName'] ?? '');
$middleName = trim($_POST['middleName'] ?? '');
$lastName = trim($_POST['lastName'] ?? '');
$college = trim($_POST['college'] ?? '');
$course = trim($_POST['course'] ?? '');
$yearLevel = trim($_POST['yearLevel'] ?? '');
$email = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';
$dataPrivacyAccepted = isset($_POST['dataPrivacy']);

/**
 * Store old input so the form does not reset after an error.
 */
$_SESSION['old'] = [
    'idNumber' => $idNumber,
    'firstName' => $firstName,
    'middleName' => $middleName,
    'lastName' => $lastName,
    'college' => $college,
    'course' => $course,
    'yearLevel' => $yearLevel,
    'email' => $email,
    'username' => $username,
    'dataPrivacy' => $dataPrivacyAccepted ? '1' : '',
];

function failRegistration(string $message): void
{
    setFlash('error', $message);
    redirect('../../public/register.php');
}

if (
    $idNumber === '' ||
    $firstName === '' ||
    $lastName === '' ||
    $college === '' ||
    $course === '' ||
    $yearLevel === '' ||
    $email === '' ||
    $username === '' ||
    $password === '' ||
    $confirmPassword === ''
) {
    failRegistration('Please fill in all required fields.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    failRegistration('Please enter a valid email address.');
}

if (strlen($password) < 8) {
    failRegistration('Password must be at least 8 characters long.');
}

if ($password !== $confirmPassword) {
    failRegistration('Passwords do not match.');
}

if (!$dataPrivacyAccepted) {
    failRegistration('You must accept the Data Privacy Policy.');
}

try {
    
    $pdo->beginTransaction();

    /**
     * Check if email or username already exists.
     */
    $stmt = $pdo->prepare("
        SELECT user_id
        FROM users
        WHERE email = :email OR username = :username
        LIMIT 1
    ");

    $stmt->execute([
        ':email' => $email,
        ':username' => $username
    ]);

    if ($stmt->fetch()) {
        failRegistration('Email or username is already taken.');
    }

    /**
     * Hash the password before saving it.
     */
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    /**
     * Insert account into users table.
     * role_id = 2 means student.
     */
    $stmt = $pdo->prepare("
        INSERT INTO users (
            role_id,
            username,
            email,
            password_hash
        )
        VALUES (
            2,
            :username,
            :email,
            :password_hash
        )
    ");

    $stmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':password_hash' => $passwordHash
    ]);

    $userId = $pdo->lastInsertId();

    /**
     * Insert student details into student_profiles table.
     */
    $stmt = $pdo->prepare("
    INSERT INTO student_profiles (
        user_id,
        first_name,
        middle_name,
        last_name,
        student_number,
        course,
        year_level,
        college
    )
    VALUES (
        :user_id,
        :first_name,
        :middle_name,
        :last_name,
        :student_number,
        :course,
        :year_level,
        :college
    )
    ");

    $stmt->execute([
        ':user_id' => $userId,
        ':first_name' => $firstName,
        ':middle_name' => $middleName,
        ':last_name' => $lastName,
        ':student_number' => $idNumber,
        ':course' => $course,
        ':year_level' => $yearLevel,
        ':college' => $college
    ]);

    $pdo->commit();

    unset($_SESSION['old']);

    setFlash('success', 'Account created successfully. You may now log in.');
    redirect('../../public/login.php');

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    failRegistration('Something went wrong while creating your account.');
}