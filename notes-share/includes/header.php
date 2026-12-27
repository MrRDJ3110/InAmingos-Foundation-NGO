<?php
/**
 * includes/header.php
 * -------------------------------------------------------------
 * Shared header layout for every page.
 */
require_once __DIR__ . '/functions.php';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notes Share</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Top bar / navigation -->
  <header class="navbar">
    <div class="container nav-inner">
      <a href="index.php" class="brand">Notes Share</a>

      <nav>
        <?php if ($user): ?>
          <span class="user-tag">Hi, <?= e($user['name']); ?> (<code><?= e($user['login_id']); ?></code>)</span>
          <a href="dashboard.php" class="nav-item">My Notes</a>
          <a href="upload.php" class="nav-item">Upload</a>
          <a href="shared-with-me.php" class="nav-item">Shared With Me</a>
          <a href="logout.php" class="nav-item btn-logout">Logout</a>
        <?php else: ?>
          <a href="login.php" class="nav-item">Login</a>
          <a href="register.php" class="btn btn-sm btn-primary">Register</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <main class="container page-content">
