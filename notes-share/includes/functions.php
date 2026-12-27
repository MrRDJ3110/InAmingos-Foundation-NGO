<?php
/**
 * includes/functions.php
 * -------------------------------------------------------------
 * Reusable helpers. Requires config/db.php (or a $pdo variable)
 * to already be loaded before this file is included.
 */

require_once __DIR__ . '/../config/db.php';

/**
 * Is a user logged in? (session was set in login.php)
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Fetch the currently logged-in user's row.
 * Returns an array (or null if not logged in / no longer exists).
 */
function current_user(): ?array
{
    if (!is_logged_in()) {
        return null;
    }
    $stmt = $GLOBALS['pdo']->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    // If the account was deleted but the session is stale, log out
    if (!$user) {
        unset($_SESSION['user_id'], $_SESSION['name'], $_SESSION['login_id']);
        return null;
    }
    return $user;
}

/**
 * Redirect to login page and stop the script (for "protected" pages).
 */
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Check access to a note: only the owner or a student it was
 * shared with may view / download. Used by BOTH the page logic and
 * the direct file download, so opening the raw URL is also safe.
 */
function has_access(int $noteId, int $userId): bool
{
    global $pdo;

    // 1. Is the note owned by this user?
    $stmt = $pdo->prepare('SELECT 1 FROM notes WHERE id = ? AND user_id = ?');
    $stmt->execute([$noteId, $userId]);
    if ($stmt->fetch()) {
        return true;
    }

    // 2. Was it shared with this user's login_id?
    $stmt = $pdo->prepare(
        'SELECT 1 FROM shares s
         JOIN users u ON u.login_id = s.share_to
         WHERE s.note_id = ? AND u.id = ?'
    );
    $stmt->execute([$noteId, $userId]);
    return (bool) $stmt->fetch();
}

/**
 * Get a note row (or null).
 */
function fetch_note(int $noteId): ?array
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM notes WHERE id = ?');
    $stmt->execute([$noteId]);
    $note = $stmt->fetch();
    return $note ?: null;
}

/**
 * Does the receiver's login ID exist? (for the share form)
 */
function login_id_exists(string $loginId): bool
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT 1 FROM users WHERE login_id = ?');
    $stmt->execute([$loginId]);
    return (bool) $stmt->fetch();
}

/**
 * Flash messages: store a one-time message, or read + clear it.
 */
function set_flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function get_flash(string $key): string
{
    $msg = $_SESSION['flash'][$key] ?? '';
    unset($_SESSION['flash'][$key]);
    return $msg;
}

/**
 * Small HTML helper: output the flash message box if one exists.
 */
function render_flash(string $key): void
{
    $msg = get_flash($key);
    if ($msg !== '') {
        // 'ok' shows a green box; anything else shows red
        $cls = $key === 'ok' ? 'flash ok' : 'flash err';
        echo "<div class=\"$cls\">" . htmlspecialchars($msg) . '</div>';
    }
}

/**
 * Allowed upload extensions, mapped to their MIME types.
 * The check is done twice: by extension AND by mime_type.
 */
function allowed_file_types(): array
{
    return [
        'pdf'  => 'application/pdf',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
    ];
}

/**
 * Escape for safe HTML output. (Used everywhere instead of
 * echoing user input straight in.)
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
