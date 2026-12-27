<?php
/**
 * register.php
 * -------------------------------------------------------------
 * Registration form. Hashes password before DB insertion.
 */
require_once 'includes/functions.php';

// If already logged in, go to dashboard
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $loginId = trim($_POST['login_id'] ?? '');
    $pass    = $_POST['password'] ?? '';

    // Simple validation
    if ($name === '' || $loginId === '' || $pass === '') {
        $error = 'All fields are required.';
    } elseif (strlen($pass) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        // Check if login_id already exists
        if (login_id_exists($loginId)) {
            $error = 'This Login ID is already taken.';
        } else {
            // Save to database
            $stmt = $pdo->prepare('INSERT INTO users (name, login_id, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([
                $name,
                $loginId,
                password_hash($pass, PASSWORD_DEFAULT) // Hash it!
            ]);

            set_flash('ok', 'Registration successful! You can now log in.');
            header('Location: login.php');
            exit;
        }
    }
}

require 'includes/header.php';
?>

<div class="card auth-card">
  <h1>Register</h1>

  <?php if ($error): ?>
    <div class="flash err"><?= e($error); ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label for="name">Full Name</label>
      <input type="text" name="name" id="name" required value="<?= e($_POST['name'] ?? ''); ?>">
    </div>

    <div class="form-group">
      <label for="login_id">Login ID (Unique)</label>
      <input type="text" name="login_id" id="login_id" required value="<?= e($_POST['login_id'] ?? ''); ?>">
    </div>

    <div class="form-group">
      <label for="password">Password (min. 6 chars)</label>
      <input type="password" name="password" id="password" required>
    </div>

    <button type="submit" class="btn btn-primary" style="width: 100%;">Create Account</button>
  </form>

  <p style="margin-top: 1.5rem; text-align: center; font-size: 0.9rem;">
    Already have an account? <a href="login.php">Login here</a>
  </p>
</div>

<?php require 'includes/footer.php'; ?>
