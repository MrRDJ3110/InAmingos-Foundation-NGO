<?php
/**
 * download.php
 * -------------------------------------------------------------
 * Protected file serving script.
 * Checks has_access() so even direct URL guessing/sharing fails
 * unless authorized.
 */
require_once 'includes/functions.php';
require_login();

$noteId = (int) ($_GET['id'] ?? 0);
$note = fetch_note($noteId);

// Security check: must exist AND user must have access
if (!$note || !has_access($noteId, $_SESSION['user_id'])) {
    http_response_code(403);
    die('Access denied.');
}

$filePath = __DIR__ . '/uploads/' . $note['stored_name'];

if (!file_exists($filePath)) {
    http_response_code(404);
    die('File not found on disk.');
}

// Determine MIME type
$allowed = allowed_file_types();
$mime = $allowed[$note['file_ext']] ?? 'application/octet-stream';

// If inline=1 is passed, open in browser (for PDF/images preview), otherwise download as attachment
$disposition = isset($_GET['inline']) ? 'inline' : 'attachment';

// Send the correct Content-Type header so the browser handles it right
header('Content-Type: ' . $mime);
header('Content-Disposition: ' . $disposition . '; filename="' . basename($note['original_name']) . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: private, max-age=0, must-revalidate');

readfile($filePath);
exit;
