<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}
require_once '../includes/storage.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    if (empty($title) || empty($content)) {
        $_SESSION['error'] = "Title and content are required.";
        header('Location: index.php');
        exit;
    }
    
    $result = addNotice($title, $content);
    if ($result) {
        $_SESSION['success'] = "Notice posted successfully!";
    } else {
        $_SESSION['error'] = "Failed to post notice.";
    }
    
    header('Location: index.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>