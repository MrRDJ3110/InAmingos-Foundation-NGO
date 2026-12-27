<?php
/**
 * shared-with-me.php
 * -------------------------------------------------------------
 * Lists notes shared with the logged-in student.
 */
require_once 'includes/functions.php';
require_login();

$loginId = $_SESSION['login_id'];

// Get notes shared with my login_id, plus owner name and login_id
$stmt = $pdo->prepare(
    'SELECT n.*, u.name as owner_name, u.login_id as owner_login_id, s.shared_at
     FROM shares s
     JOIN notes n ON n.id = s.note_id
     JOIN users u ON u.id = n.user_id
     WHERE s.share_to = ?
     ORDER BY s.shared_at DESC'
);
$stmt->execute([$loginId]);
$sharedNotes = $stmt->fetchAll();

require 'includes/header.php';
?>

<h1>Shared With Me</h1>

<div class="card">
  <?php if (empty($sharedNotes)): ?>
    <div class="empty-msg">
      <p>No notes have been shared with you yet.</p>
    </div>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Title</th>
            <th>Subject</th>
            <th>Sender</th>
            <th>Shared On</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($sharedNotes as $note): ?>
            <tr>
              <td><strong><?= e($note['title']); ?></strong></td>
              <td><?= e($note['subject']); ?></td>
              <td><?= e($note['owner_name']); ?> (<code><?= e($note['owner_login_id']); ?></code>)</td>
              <td style="font-size: 0.85rem; color: var(--muted);">
                <?= date('d M Y', strtotime($note['shared_at'])); ?>
              </td>
              <td class="action-links">
                <a href="view.php?id=<?= $note['id']; ?>">View</a>
                <a href="download.php?id=<?= $note['id']; ?>">Download</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
