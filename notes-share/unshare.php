<?php
/**
 * unshare.php
 * -------------------------------------------------------------
 * Removes access for a specific student login ID on a note.
 */
require_once 'includes/functions.php';
require_login();

$noteId  = (int) ($_GET['note_id'] ?? 0);
$loginId = $_GET['login_id'] ?? '';

$note = fetch_note($noteId);

// Security: ensure owner
if ($note && $note['user_id'] == $_SESSION['user_id']) {
    $stmt = $pdo->prepare('DELETE FROM shares WHERE note_id = ? AND share_to = ?');
    $stmt->execute([$noteId, $loginId]);
    set_flash('ok', 'Access removed for ' . $loginId);
} else {
    set_flash('err', 'Permission denied.');
}

header('Location: dashboard.php');
exit;
