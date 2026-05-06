<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php'); exit;
}
require_once '../includes/storage.php';
$notices      = getNotices();
$users        = getUsers();
$flash_ok     = $_SESSION['success'] ?? ''; unset($_SESSION['success']);
$flash_err    = $_SESSION['error']   ?? ''; unset($_SESSION['error']);
$notice_count = count($notices);
$user_count   = count($users);
$resident_count = count(array_filter($users, fn($u) => $u['role'] === 'user'));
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
<div class="app-layout">

  <!-- ── Sidebar ── -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-logo">🏘️</div>
      <div class="sidebar-brand">
        <h2>Notice System</h2>
        <span>Village Admin Portal</span>
      </div>
    </div>

    <div class="sidebar-user">
      <div class="sidebar-avatar"><?php echo strtoupper(substr($_SESSION['username'],0,1)); ?></div>
      <div class="sidebar-user-info">
        <h4><?php echo htmlspecialchars($_SESSION['username']); ?></h4>
        <span>Administrator</span>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="sidebar-nav-label">Main</div>
      <a href="index.php" class="nav-item active">
        <span class="nav-icon">📊</span> Dashboard
      </a>
      <a href="index.php#post-form" class="nav-item">
        <span class="nav-icon">✍️</span> Post Notice
      </a>

      <div class="sidebar-nav-label">Manage</div>
      <a href="index.php#notices" class="nav-item">
        <span class="nav-icon">📋</span> All Notices
        <span class="badge badge-primary" style="margin-left:auto;"><?php echo $notice_count; ?></span>
      </a>
      <a href="../install.php" class="nav-item">
        <span class="nav-icon">🗄️</span> Database
      </a>
    </nav>

    <div class="sidebar-footer">
      <a href="../logout.php" class="sidebar-logout">
        <span style="font-size:17px;">🚪</span> Sign Out
      </a>
    </div>
  </aside>

  <!-- ── Main ── -->
  <div class="main-content">

    <!-- Topbar -->
    <header class="topbar">
      <div class="topbar-left">
        <h1>Admin Dashboard</h1>
        <p>Manage village notices and residents</p>
      </div>
      <div class="topbar-right">
        <span style="font-size:13px;color:var(--text-3);">
          📅 <?php echo date('D, d M Y'); ?>
        </span>
        <a href="../logout.php" class="btn btn-secondary btn-sm">🚪 Logout</a>
      </div>
    </header>

    <!-- Page Body -->
    <div class="page-body">

      <!-- Flash Messages -->
      <?php if ($flash_ok): ?>
      <div class="alert alert-success"><span class="alert-icon">✅</span><?php echo htmlspecialchars($flash_ok); ?></div>
      <?php endif; ?>
      <?php if ($flash_err): ?>
      <div class="alert alert-error"><span class="alert-icon">⚠️</span><?php echo htmlspecialchars($flash_err); ?></div>
      <?php endif; ?>

      <!-- Stats -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon-wrap si-indigo">📢</div>
          <div class="stat-info">
            <h3><?php echo $notice_count; ?></h3>
            <p>Total Notices</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon-wrap si-green">👥</div>
          <div class="stat-info">
            <h3><?php echo $resident_count; ?></h3>
            <p>Registered Residents</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon-wrap si-blue">📅</div>
          <div class="stat-info">
            <h3><?php echo date('d M'); ?></h3>
            <p>Today</p>
          </div>
        </div>
      </div>

      <!-- Post Notice Form -->
      <div class="card" id="post-form">
        <div class="card-head">
          <div class="card-head-left">
            <div class="card-head-icon">✍️</div>
            <div>
              <h2>Post a New Notice</h2>
              <p>Publish an announcement to all residents</p>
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
                        placeholder="Write the full notice content here…"></textarea>
            </div>
            <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
              <button type="submit" class="btn btn-primary">
                📢 Publish Notice
              </button>
              <span style="font-size:13px;color:var(--text-3);">
                All registered residents will be able to see this immediately.
              </span>
            </div>
          </form>
        </div>
      </div>

      <!-- All Notices -->
      <div class="card" id="notices">
        <div class="card-head">
          <div class="card-head-left">
            <div class="card-head-icon">📋</div>
            <div>
              <h2>All Notices</h2>
              <p><?php echo $notice_count; ?> notice<?php echo $notice_count !== 1 ? 's' : ''; ?> published</p>
            </div>
          </div>
        </div>

        <div class="notice-list">
          <?php if (empty($notices)): ?>
          <div class="empty-state">
            <span class="empty-emoji">📭</span>
            <h3>No notices yet</h3>
            <p>Post your first notice above and it will appear here for all residents.</p>
          </div>
          <?php else: ?>
            <?php foreach ($notices as $notice): ?>
            <div class="notice-item">
              <div class="notice-top">
                <h3 class="notice-title"><?php echo htmlspecialchars($notice['title']); ?></h3>
                <span class="notice-tag">📢 Notice</span>
              </div>
              <p class="notice-body"><?php echo nl2br(htmlspecialchars($notice['content'])); ?></p>
              <div class="notice-footer">
                <div class="notice-meta">
                  🕐 Posted: <?php echo date('D d M Y, g:i A', strtotime($notice['created_at'])); ?>
                  <?php if (!empty($notice['updated_at'])): ?>
                    &nbsp;·&nbsp; Updated: <?php echo date('d M Y', strtotime($notice['updated_at'])); ?>
                  <?php endif; ?>
                </div>
                <div class="notice-actions">
                  <a href="edit_notice.php?id=<?php echo $notice['id']; ?>" class="btn btn-secondary btn-sm">
                    ✏️ Edit
                  </a>
                  <a href="delete_notice.php?id=<?php echo $notice['id']; ?>"
                     class="btn btn-danger btn-sm"
                     onclick="return confirm('Delete this notice permanently?');">
                    🗑️ Delete
                  </a>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

    </div><!-- /page-body -->
  </div><!-- /main-content -->
</div><!-- /app-layout -->
</body>
</html>