<?php
/**
 * delete.php
 * -------------------------------------------------------------
 * Deletes a note from disk and database (owner only).
 */
require_once 'includes/functions.php';
require_login();

$noteId = (int) ($_GET['id'] ?? 0);
$note = fetch_note($noteId);

if (!$note || $note['user_id'] != $_SESSION['user_id']) {
    set_flash('err', 'Note not found or permission denied.');
    header('Location: dashboard.php');
    exit;
}

// Handle confirmation form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete file from disk
    $filePath = __DIR__ . '/uploads/' . $note['stored_name'];
    if (file_exists($filePath)) {
        @unlink($filePath);
    }

    // Delete from DB (shares cascade delete automatically if FK is set, but let's be thorough)
    $stmt = $pdo->prepare('DELETE FROM notes WHERE id = ?');
    $stmt->execute([$noteId]);

    set_flash('ok', 'Note deleted successfully.');
    header('Location: dashboard.php');
    exit;
}

require 'includes/header.php';
?>

<div class="card auth-card" style="text-align: center;">
  <h1>Delete Note</h1>
  <p style="margin-bottom: 1.5rem;">
    Are you sure you want to delete <strong><?= e($note['title']); ?></strong>?<br>
    <span style="font-size: 0.85rem; color: var(--err);">This action cannot be undone.</span>
  </p>

  <form method="POST">
    <button type="submit" class="btn btn-danger" style="margin-right: 0.5rem;">Yes, Delete</button>
    <a href="dashboard.php" class="btn" style="background: #e2e8f0; color: var(--ink);">Cancel</a>
  </form>
</div>

<?php require 'includes/footer.php'; ?>
