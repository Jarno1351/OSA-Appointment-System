<?php

require_once __DIR__ . '/authMiddleware.php';

if (!isset($_SESSION['role_id']) || (int) $_SESSION['role_id'] !== 2) {
    header('Location: /CLEARANCESYSTEM/public/admin/dashboard.php');
    exit;
}