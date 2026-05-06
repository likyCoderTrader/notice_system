<?php
require_once 'db.php';

function getNotices() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM notices ORDER BY created_at DESC");
    return $stmt->fetchAll();
}

function getNoticeById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM notices WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function addNotice($title, $content) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO notices (title, content, created_at) VALUES (?, ?, NOW())");
    if ($stmt->execute([$title, $content])) {
        return getNoticeById($pdo->lastInsertId());
    }
    return null;
}

function updateNotice($id, $title, $content) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE notices SET title = ?, content = ?, updated_at = NOW() WHERE id = ?");
    return $stmt->execute([$title, $content, $id]);
}

function deleteNotice($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM notices WHERE id = ?");
    return $stmt->execute([$id]);
}

function getUsers() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
    return $stmt->fetchAll();
}

function getUserByUsername($username) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    return $stmt->fetch();
}

function addUser($username, $password, $role = 'user') {
    global $pdo;
    // Check if user exists
    if (getUserByUsername($username)) {
        return null;
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role, created_at) VALUES (?, ?, ?, NOW())");
    if ($stmt->execute([$username, $hash, $role])) {
        $stmt2 = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt2->execute([$pdo->lastInsertId()]);
        return $stmt2->fetch();
    }
    return null;
}
?>