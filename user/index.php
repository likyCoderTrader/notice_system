<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once '../includes/storage.php';

$notices = getNotices();

$flash_success = $_SESSION['success'] ?? '';
$flash_error   = $_SESSION['error']   ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Resident Dashboard – View community notices on the Village Notice System.">
    <title>Resident Dashboard – Village Notice System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="dashboard-wrapper">
    <!-- Top Bar -->
    <nav class="topbar">
        <div class="topbar-inner">
            <div class="topbar-brand">
                <div class="topbar-logo">🏘️</div>
                <div>
                    <h2>Village Notice System</h2>
                    <span>Community Portal</span>
                </div>
            </div>
            <div class="topbar-nav">
                <div class="topbar-user">
                    <div class="topbar-avatar"><?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?></div>
                    <span class="topbar-username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <span class="topbar-badge">Resident</span>
                </div>
                <a href="../logout.php" class="topbar-logout">
                    🚪 Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="dashboard-content">
        <!-- Page Header -->
        <div class="page-header">
            <div>
                <h1 class="page-title">📄 Community Notices</h1>
                <p class="page-subtitle">Stay up to date with the latest announcements from your village leader</p>
            </div>
        </div>

        <!-- Flash Messages -->
        <?php if ($flash_success): ?>
            <div class="flash-container">
                <div class="alert alert-success">
                    <span class="alert-icon">✅</span>
                    <?php echo htmlspecialchars($flash_success); ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($flash_error): ?>
            <div class="flash-container">
                <div class="alert alert-error">
                    <span class="alert-icon">⚠️</span>
                    <?php echo htmlspecialchars($flash_error); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="stats-row" style="margin-bottom:28px;">
            <div class="stat-card">
                <div class="stat-icon blue">📢</div>
                <div class="stat-info">
                    <h3><?php echo count($notices); ?></h3>
                    <p>Active Notices</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon cyan">🗓️</div>
                <div class="stat-info">
                    <h3><?php echo date('d M'); ?></h3>
                    <p>Today</p>
                </div>
            </div>
        </div>

        <!-- Notices List -->
        <div class="card">
            <div class="card-header">
                <div class="card-header-title">
                    <div class="card-header-icon">📋</div>
                    <div>
                        <h2>Latest Notices</h2>
                        <p>Newest announcements from your village leader</p>
                    </div>
                </div>
            </div>

            <?php if (empty($notices)): ?>
                <div class="empty-state">
                    <span class="empty-icon">📭</span>
                    <h3>No notices yet</h3>
                    <p>Check back soon – your village leader will post announcements here.</p>
                </div>
            <?php else: ?>
                <?php foreach ($notices as $notice): ?>
                    <div class="notice-item">
                        <div class="notice-item-header">
                            <h3 class="notice-title"><?php echo htmlspecialchars($notice['title']); ?></h3>
                            <span class="notice-badge">📢 Notice</span>
                        </div>
                        <p class="notice-content">
                            <?php echo nl2br(htmlspecialchars($notice['content'])); ?>
                        </p>
                        <div class="notice-meta">
                            <span>🕐</span>
                            <span>Posted: <?php echo date('D, d M Y · g:i A', strtotime($notice['created_at'])); ?></span>
                            <?php if (!empty($notice['updated_at'])): ?>
                                <span class="notice-meta-dot"></span>
                                <span>Updated: <?php echo date('d M Y', strtotime($notice['updated_at'])); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>