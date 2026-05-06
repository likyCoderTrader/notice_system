<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}
require_once '../includes/storage.php';

$notice_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (deleteNotice($notice_id)) {
    $_SESSION['success'] = "Notice deleted successfully!";
} else {
    $_SESSION['error'] = "Failed to delete notice.";
}

header('Location: index.php');
exit;
?>