<?php
require 'function.php';

redirect_if_not_logged_in();
redirect_if_not_role('operator');

if (!isset($_GET['id'])) {
    header("Location: dashboard_operator.php");
    exit;
}

$id = (int)$_GET['id'];
$operator_id = $_SESSION['user_id'];

if (acknowledge_handover_by_operator($id, $operator_id)) {
    // Sukses acknowledge
} else {
    // Bisa tambahkan handling error
}

header("Location: dashboard_operator.php");
exit;
