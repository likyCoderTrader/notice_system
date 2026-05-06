<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}
require_once '../includes/storage.php';

$notices      = getNotices();
$users        = getUsers();
$notice_count = count($notices);
$user_count   = count($users);

$flash_success = $_SESSION['success'] ?? '';
$flash_error   = $_SESSION['error']   ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admin Dashboard – Village Notice System">
    <title>Admin Dashboard – Village Notice System</title>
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
                    <span>Administration Panel</span>
                </div>
            </div>
            <div class="topbar-nav">
                <div class="topbar-user">
                    <div class="topbar-avatar"><?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?></div>
                    <span class="topbar-username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <span class="topbar-badge">Admin</span>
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
                <h1 class="page-title">📊 Admin Dashboard</h1>
                <p class="page-subtitle">Manage and publish village notices for your community</p>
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
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon blue">📢</div>
                <div class="stat-info">
                    <h3><?php echo $notice_count; ?></h3>
                    <p>Total Notices</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">👥</div>
                <div class="stat-info">
                    <h3><?php echo $user_count; ?></h3>
                    <p>Registered Residents</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon cyan">🗓️</div>
                <div class="stat-info">
                    <h3><?php echo date('d M'); ?></h3>
                    <p>Today's Date</p>
                </div>
            </div>
        </div>

        <!-- Post Notice Form -->
        <div class="card">
            <div class="card-header">
                <div class="card-header-title">
                    <div class="card-header-icon">✍️</div>
                    <div>
                        <h2>Post New Notice</h2>
                        <p>Publish an announcement for all residents</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="post_notice.php" id="post-notice-form">
                    <div class="form-group">
                        <label for="title">Notice Title</label>
                        <input type="text" id="title" name="title" required
                               placeholder="e.g. Community Meeting – Saturday 10am">
                    </div>
                    <div class="form-group">
                        <label for="content">Notice Content</label>
                        <textarea id="content" name="content" required
                                  placeholder="Describe the notice in full detail…"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="max-width:280px;">
                        📢 Publish Notice
                    </button>
                </form>
            </div>
        </div>

        <!-- Notices List -->
        <div class="card">
            <div class="card-header">
                <div class="card-header-title">
                    <div class="card-header-icon">📋</div>
                    <div>
                        <h2>All Notices</h2>
                        <p><?php echo $notice_count; ?> notice<?php echo $notice_count !== 1 ? 's' : ''; ?> published</p>
                    </div>
                </div>
            </div>

            <?php if (empty($notices)): ?>
                <div class="empty-state">
                    <span class="empty-icon">📭</span>
                    <h3>No notices yet</h3>
                    <p>Post your first notice above and it will appear here.</p>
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
                        <div class="notice-actions">
                            <a href="edit_notice.php?id=<?php echo $notice['id']; ?>" class="btn btn-info btn-sm">
                                ✏️ Edit
                            </a>
                            <a href="delete_notice.php?id=<?php echo $notice['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this notice permanently?')">
                                🗑️ Delete
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>