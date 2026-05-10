<?php

session_start();

require_once __DIR__ . '/../helpers/redirect.php';

session_unset();
session_destroy();

redirect('../../public/login.php');