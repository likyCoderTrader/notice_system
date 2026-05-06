<?php
// includes/db.php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'notice_system';

try {
    $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Check if database exists and select it
    $stmt = $pdo->query("SHOW DATABASES LIKE '$db_name'");
    if ($stmt->rowCount() > 0) {
        $pdo->exec("USE `$db_name`");
    } else {
        // If script is not install.php, prompt to install
        if (basename($_SERVER['PHP_SELF']) !== 'install.php') {
            die("Database not found. Please run <a href='install.php'>install.php</a> first.");
        }
    }
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>