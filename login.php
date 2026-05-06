<?php
session_start();
require_once 'includes/storage.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        $user = getUserByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];
            header('Location: ' . ($user['role'] === 'admin' ? 'admin/index.php' : 'user/index.php'));
            exit;
        }
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Village Notice System – Sign in to access community notices.">
<title>Sign In – Village Notice System</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="auth-page">

  <!-- Left branding panel -->
  <div class="auth-side">
    <div class="auth-side-content">
      <div class="auth-side-logo">🏘️</div>
      <h1>Village Notice System</h1>
      <p>A centralised digital notice board keeping every resident informed — anytime, anywhere.</p>
      <div class="auth-side-features">
        <div class="auth-feature">
          <span class="auth-feature-icon">📢</span>
          Instant announcements from village leaders
        </div>
        <div class="auth-feature">
          <span class="auth-feature-icon">📋</span>
          View all past notices in one place
        </div>
        <div class="auth-feature">
          <span class="auth-feature-icon">🔒</span>
          Secure login for residents and admins
        </div>
      </div>
    </div>
  </div>

  <!-- Right form panel -->
  <div class="auth-form-side">
    <div class="auth-form-box">
      <h2>Welcome back 👋</h2>
      <p class="auth-subtitle">Sign in to access community notices</p>

      <?php if ($error): ?>
      <div class="alert alert-error">
        <span class="alert-icon">⚠️</span><?php echo htmlspecialchars($error); ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="" autocomplete="on" id="login-form">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" required placeholder="Your username"
                 value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                 autocomplete="username">
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required placeholder="Your password"
                 autocomplete="current-password">
        </div>
        <button type="submit" id="login-btn" class="btn btn-primary btn-primary-full">
          Sign In →
        </button>
      </form>

      <div class="hint-box">
        💡 Default admin — <strong>admin</strong> / <strong>admin123</strong>
      </div>

      <div class="auth-link-row">
        Don't have an account? <a href="register.php">Create one here</a>
      </div>
    </div>
  </div>

</div>
</body>
</html>