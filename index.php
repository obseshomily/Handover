<?php
require 'function.php';
redirect_if_not_logged_in();

// Ambil role dari session
$role = $_SESSION['role'] ?? '';

// Arahkan ke halaman dashboard sesuai role
switch ($role) {
    case 'operator':
        header("Location: dashboard_operator.php");
        break;
    case 'senior':
        header("Location: dashboard_senior.php");
        break;
    case 'leader':
        header("Location: dashboard_leader.php");
        break;
    default:
        // Jika role tidak dikenal, logout paksa
        session_destroy();
        header("Location: login.php");
        break;
}
exit;
