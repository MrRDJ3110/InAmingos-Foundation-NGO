<?php
/**
 * login.php
 * -------------------------------------------------------------
 * Sign-in form. Verifies hashed password.
 */
require_once 'includes/functions.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginId = trim($_POST['login_id'] ?? '');
    $pass    = $_POST['password'] ?? '';

    if ($loginId === '' || $pass === '') {
        $error = 'Please enter both fields.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE login_id = ?');
        $stmt->execute([$loginId]);
        $user = $stmt->fetch();

        if ($user && password_verify($pass, $user['password_hash'])) {
            // Success! Store in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['login_id'] = $user['login_id'];

            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid Login ID or Password.';
        }
    }
}

require 'includes/header.php';
?>

<div class="card auth-card">
  <h1>Login</h1>

  <?php render_flash('ok'); ?>
  <?php if ($error): ?>
    <div class="flash err"><?= e($error); ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label for="login_id">Login ID</label>
      <input type="text" name="login_id" id="login_id" required value="<?= e($_POST['login_id'] ?? ''); ?>">
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" name="password" id="password" required>
    </div>

    <button type="submit" class="btn btn-primary" style="width: 100%;">Sign In</button>
  </form>

  <p style="margin-top: 1.5rem; text-align: center; font-size: 0.9rem;">
    New here? <a href="register.php">Register now</a>
  </p>
</div>

<?php require 'includes/footer.php'; ?>
