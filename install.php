<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'notice_system';

try {
    // Connect without database first
    $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database created or already exists.<br>";
    
    // Select database
    $pdo->exec("USE `$db_name`");
    
    // Create users table
    $sql_users = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'user') DEFAULT 'user',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_users);
    echo "Users table created.<br>";
    
    // Create notices table
    $sql_notices = "
    CREATE TABLE IF NOT EXISTS notices (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NULL
    )";
    $pdo->exec($sql_notices);
    echo "Notices table created.<br>";
    
    // Check if admin exists
    $stmt = $pdo->query("SELECT * FROM users WHERE username = 'admin'");
    if ($stmt->rowCount() == 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("INSERT INTO users (username, password, role) VALUES ('admin', '$hash', 'admin')");
        echo "Default admin user created (username: admin, password: admin123).<br>";
    } else {
        echo "Admin user already exists.<br>";
    }
    
    // We can also migrate existing JSON data if needed, but for now we just start fresh
    $data_dir = __DIR__ . '/data';
    if (file_exists($data_dir . '/notices.json')) {
        $notices = json_decode(file_get_contents($data_dir . '/notices.json'), true);
        if (is_array($notices)) {
            $stmt = $pdo->prepare("INSERT INTO notices (title, content, created_at) VALUES (?, ?, ?)");
            foreach ($notices as $n) {
                try {
                    $stmt->execute([$n['title'], $n['content'], $n['created_at']]);
                } catch(PDOException $e) {} // skip duplicates or errors
            }
            echo "Migrated JSON notices to database.<br>";
            rename($data_dir . '/notices.json', $data_dir . '/notices.json.bak');
        }
    }
    
    if (file_exists($data_dir . '/users.json')) {
        $users = json_decode(file_get_contents($data_dir . '/users.json'), true);
        if (is_array($users)) {
            $stmt = $pdo->prepare("INSERT IGNORE INTO users (username, password, role, created_at) VALUES (?, ?, ?, ?)");
            foreach ($users as $u) {
                if ($u['username'] !== 'admin') {
                    try {
                        $stmt->execute([$u['username'], $u['password'], $u['role'], $u['created_at']]);
                    } catch(PDOException $e) {}
                }
            }
            echo "Migrated JSON users to database.<br>";
            rename($data_dir . '/users.json', $data_dir . '/users.json.bak');
        }
    }
    
    echo "<strong>Installation/Migration completed successfully!</strong><br>";
    echo "<a href='login.php'>Go to Login Page</a>";
    
} catch (PDOException $e) {
    die("Installation failed: " . $e->getMessage());
}
?>