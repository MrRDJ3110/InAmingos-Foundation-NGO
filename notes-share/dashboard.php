<?php
/**
 * dashboard.php
 * -------------------------------------------------------------
 * "My Notes" — list of notes owned by the student.
 */
require_once 'includes/functions.php';
require_login();

$userId = $_SESSION['user_id'];

// Fetch my notes
$stmt = $pdo->prepare('SELECT * FROM notes WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$userId]);
$notes = $stmt->fetchAll();

require 'includes/header.php';
?>

<div class="header-action">
  <h1>My Notes</h1>
  <?php render_flash('ok'); ?>
  <?php render_flash('err'); ?>
</div>

<div class="card">
  <?php if (empty($notes)): ?>
    <div class="empty-msg">
      <p>You haven't uploaded any notes yet.</p>
      <a href="upload.php" class="btn btn-primary" style="margin-top: 1rem;">Upload Your First Note</a>
    </div>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Title</th>
            <th>Subject</th>
            <th>Shared With</th>
            <th>Uploaded</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($notes as $note): ?>
            <?php
              // Fetch who this specific note is shared with
              $sStmt = $pdo->prepare('SELECT share_to FROM shares WHERE note_id = ?');
              $sStmt->execute([$note['id']]);
              $shares = $sStmt->fetchAll(PDO::FETCH_COLUMN);
            ?>
            <tr>
              <td><strong><?= e($note['title']); ?></strong></td>
              <td><?= e($note['subject']); ?></td>
              <td style="font-size: 0.8rem;">
                <?php if ($shares): ?>
                  <?php foreach ($shares as $sid): ?>
                    <span style="display: inline-block; background: #eee; padding: 2px 6px; border-radius: 4px; margin: 1px;">
                      <?= e($sid); ?>
                      <a href="unshare.php?note_id=<?= $note['id']; ?>&login_id=<?= urlencode($sid); ?>" title="Unshare" style="color: var(--err); text-decoration: none; font-weight: bold; margin-left: 4px;">&times;</a>
                    </span>
                  <?php endforeach; ?>
                <?php else: ?>
                  <span style="color: #ccc;">Private</span>
                <?php endif; ?>
              </td>
              <td style="font-size: 0.85rem; color: var(--muted);">
                <?= date('d M Y', strtotime($note['created_at'])); ?>
              </td>
              <td class="action-links">
                <a href="view.php?id=<?= $note['id']; ?>">View</a>
                <a href="download.php?id=<?= $note['id']; ?>">Download</a>
                <a href="share.php?id=<?= $note['id']; ?>">Share</a>
                <a href="delete.php?id=<?= $note['id']; ?>" style="color: var(--err);">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
