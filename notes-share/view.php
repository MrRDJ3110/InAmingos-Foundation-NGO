<?php
/**
 * view.php
 * -------------------------------------------------------------
 * Displays a note (PDF embedded, or image, or DOCX info).
 * Protected by has_access() — direct link opening is checked.
 */
require_once 'includes/functions.php';
require_login();

$noteId = (int) ($_GET['id'] ?? 0);
$note = fetch_note($noteId);

if (!$note || !has_access($noteId, $_SESSION['user_id'])) {
    require 'includes/header.php';
    echo '<div class="card"><div class="flash err">Access denied or note not found.</div><a href="dashboard.php">&larr; Back</a></div>';
    require 'includes/footer.php';
    exit;
}

require 'includes/header.php';
?>

<div class="card">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
    <div>
      <h1><?= e($note['title']); ?></h1>
      <p style="color: var(--muted); font-size: 0.9rem;">
        Subject: <strong><?= e($note['subject']); ?></strong> | File: <?= e($note['original_name']); ?>
      </p>
    </div>
    <div>
      <a href="download.php?id=<?= $note['id']; ?>" class="btn btn-primary btn-sm">Download File</a>
      <a href="dashboard.php" class="btn btn-sm" style="background:#e2e8f0; color:var(--ink); margin-left:0.5rem;">Back</a>
    </div>
  </div>

  <hr style="border: none; border-top: 1px solid var(--line); margin: 1.5rem 0;">

  <!-- Preview area depending on file type -->
  <div style="text-align: center;">
    <?php if ($note['file_ext'] === 'pdf'): ?>
      <iframe src="download.php?id=<?= $note['id']; ?>&inline=1" style="width: 100%; height: 600px; border: 1px solid var(--line); border-radius: 6px;"></iframe>
    <?php elseif (in_array($note['file_ext'], ['jpg', 'jpeg', 'png'])): ?>
      <img src="download.php?id=<?= $note['id']; ?>&inline=1" alt="<?= e($note['title']); ?>" style="max-width: 100%; max-height: 600px; border-radius: 6px; box-shadow: var(--shadow);">
    <?php else: ?>
      <div style="padding: 3rem; background: var(--bg); border-radius: 6px; color: var(--muted);">
        <p>Preview not available for <strong>.<?= e($note['file_ext']); ?></strong> files.</p>
        <p style="margin-top: 1rem;">Click download above to view it on your device.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
