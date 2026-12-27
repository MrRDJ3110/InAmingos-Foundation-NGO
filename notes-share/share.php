<?php
/**
 * share.php
 * -------------------------------------------------------------
 * Form to share a note with another student by login ID.
 */
require_once 'includes/functions.php';
require_login();

$noteId = (int) ($_GET['id'] ?? 0);
$note = fetch_note($noteId);

// Security: ensure note exists and current user is owner
if (!$note || $note['user_id'] != $_SESSION['user_id']) {
    set_flash('err', 'Note not found or permission denied.');
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetLoginId = trim($_POST['share_to'] ?? '');

    if ($targetLoginId === '') {
        $error = 'Please enter a Login ID.';
    } elseif ($targetLoginId === $_SESSION['login_id']) {
        $error = 'You cannot share a note with yourself.';
    } else {
        // Check if student exists
        if (!login_id_exists($targetLoginId)) {
            $error = 'Student with Login ID "' . htmlspecialchars($targetLoginId) . '" does not exist.';
        } else {
            // Try to insert share
            try {
                $stmt = $pdo->prepare('INSERT INTO shares (note_id, share_to) VALUES (?, ?)');
                $stmt->execute([$noteId, $targetLoginId]);

                set_flash('ok', 'Note shared successfully with ' . $targetLoginId . '!');
                header('Location: dashboard.php');
                exit;
            } catch (PDOException $e) {
                // If UNIQUE constraint fails, it means it's already shared with them
                if ($e->getCode() == 23000) {
                    $error = 'This note is already shared with that student.';
                } else {
                    $error = 'Database error: ' . $e->getMessage();
                }
            }
        }
    }
}

require 'includes/header.php';
?>

<div class="card" style="max-width: 500px; margin: 0 auto;">
  <h1>Share Note</h1>
  <p style="margin-bottom: 1.5rem; color: var(--muted); font-size: 0.9rem;">
    Note: <strong><?= e($note['title']); ?></strong>
  </p>

  <?php if ($error): ?>
    <div class="flash err"><?= e($error); ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label for="share_to">Student's Login ID</label>
      <input type="text" name="share_to" id="share_to" required placeholder="e.g. student123" value="<?= e($_POST['share_to'] ?? ''); ?>">
    </div>

    <div style="margin-top: 1.5rem;">
      <button type="submit" class="btn btn-primary">Share Note</button>
      <a href="dashboard.php" style="margin-left: 1rem; font-size: 0.9rem; color: var(--muted);">Back to Dashboard</a>
    </div>
  </form>
</div>

<?php require 'includes/footer.php'; ?>
