<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}
require_once '../includes/storage.php';

$notice_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$notice    = getNoticeById($notice_id);

if (!$notice) {
    $_SESSION['error'] = "Notice not found.";
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title   = trim($_POST['title']   ?? '');
    $content = trim($_POST['content'] ?? '');

    if (empty($title) || empty($content)) {
        $_SESSION['error'] = "Title and content are required.";
    } else {
        if (updateNotice($notice_id, $title, $content)) {
            $_SESSION['success'] = "Notice updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update notice.";
        }
    }
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Notice – Village Notice System</title>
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
                <a href="../logout.php" class="topbar-logout">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <div class="dashboard-content">
        <a href="index.php" class="back-link">← Back to Dashboard</a>

        <div class="page-header">
            <div>
                <h1 class="page-title">✏️ Edit Notice</h1>
                <p class="page-subtitle">Update the content of an existing notice</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-header-title">
                    <div class="card-header-icon">📝</div>
                    <div>
                        <h2>Editing Notice #<?php echo $notice['id']; ?></h2>
                        <p>Posted on <?php echo date('d M Y', strtotime($notice['created_at'])); ?></p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="title">Notice Title</label>
                        <input type="text" id="title" name="title" required
                               value="<?php echo htmlspecialchars($notice['title']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="content">Notice Content</label>
                        <textarea id="content" name="content" required><?php echo htmlspecialchars($notice['content']); ?></textarea>
                    </div>
                    <div style="display:flex;gap:12px;flex-wrap:wrap;">
                        <button type="submit" class="btn btn-primary" style="max-width:220px;">
                            💾 Save Changes
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            ✕ Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>