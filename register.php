<?php
session_start();
require_once 'includes/storage.php';
$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username         = trim($_POST['username'] ?? '');
    $password         = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields.";
    } elseif (strlen($username) < 3) {
        $error = "Username must be at least 3 characters.";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = "Only letters, numbers and underscores allowed in username.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (getUserByUsername($username)) {
        $error = "That username is already taken. Please choose another.";
    } else {
        if (addUser($username, $password, 'user')) {
            $success = "Account created! You can now sign in.";
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Register as a resident on the Village Notice System.">
<title>Create Account – Village Notice System</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="auth-page">

  <!-- Left panel -->
  <div class="auth-side">
    <div class="auth-side-content">
      <div class="auth-side-logo">✨</div>
      <h1>Join Your Village</h1>
      <p>Register to access the community notice board and stay informed about every announcement.</p>
      <div class="auth-side-features">
        <div class="auth-feature">
          <span class="auth-feature-icon">🆓</span>
          Free to register — takes 30 seconds
        </div>
        <div class="auth-feature">
          <span class="auth-feature-icon">🔔</span>
          Never miss an important notice
        </div>
        <div class="auth-feature">
          <span class="auth-feature-icon">📱</span>
          Access from any device, anywhere
        </div>
      </div>
    </div>
  </div>

  <!-- Right form panel -->
  <div class="auth-form-side">
    <div class="auth-form-box">
      <h2>Create your account</h2>
      <p class="auth-subtitle">Join the community notice board today</p>

      <?php if ($success): ?>
      <div class="alert alert-success">
        <span class="alert-icon">✅</span><?php echo htmlspecialchars($success); ?>
      </div>
      <?php endif; ?>
      <?php if ($error): ?>
      <div class="alert alert-error">
        <span class="alert-icon">⚠️</span><?php echo htmlspecialchars($error); ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="" autocomplete="on" id="register-form">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" required maxlength="50"
                 placeholder="Choose a unique username"
                 value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                 autocomplete="username">
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required minlength="6"
                 placeholder="Minimum 6 characters"
                 autocomplete="new-password">
        </div>
        <div class="form-group">
          <label for="confirm_password">Confirm Password</label>
          <input type="password" id="confirm_password" name="confirm_password" required
                 placeholder="Retype your password"
                 autocomplete="new-password">
        </div>
        <button type="submit" id="register-btn" class="btn btn-primary btn-primary-full">
          Create Account →
        </button>
      </form>

      <div class="auth-link-row">
        Already have an account? <a href="login.php">Sign in here</a>
      </div>
    </div>
  </div>

</div>
</body>
</html>