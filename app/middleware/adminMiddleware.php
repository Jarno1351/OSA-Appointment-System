<?php

require_once __DIR__ . '/authMiddleware.php';

if (!isset($_SESSION['role_id']) || (int) $_SESSION['role_id'] !== 1) {
    header('Location: /CLEARANCESYSTEM/public/student/dashboard.php');
    exit;
}