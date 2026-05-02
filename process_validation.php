<?php
require 'function.php';
redirect_if_not_logged_in();

// Pastikan hanya Senior yang boleh akses
if ($_SESSION['role'] !== 'senior') {
    header("Location: index.php");
    exit;
}

// Ambil ID handover dari query string
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $senior_id = $_SESSION['user_id'];
    $now = date('Y-m-d H:i:s');

    // Update status dan validasi
    $query = "
        UPDATE handover 
        SET 
            status = 'Outstanding Handover', 
            validated_by = $senior_id, 
            validated_at = '$now'
        WHERE id = $id 
          AND status = 'Need Validation Senior'
    ";
    mysqli_query($koneksi, $query);
}

// Setelah proses, kembali ke dashboard senior
header("Location: dashboard_senior.php");
exit;
