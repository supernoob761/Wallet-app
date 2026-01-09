<?php
session_start();

require_once __DIR__ . '/../vendor/autoload.php';

// Auth guard
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../src/Views/dashboard.php';
