<?php
/**
 * upload.php
 * -------------------------------------------------------------
 * File upload form. Handles disk storage and DB entry.
 */
require_once 'includes/functions.php';
require_login();

$error = '';
$allowed = allowed_file_types();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $file    = $_FILES['note_file'] ?? null;

    if ($title === '' || $subject === '' || !$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        $error = 'Please fill all fields and choose a file.';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'File upload failed (Code: ' . $file['error'] . ')';
    } elseif ($file['size'] > 5 * 1024 * 1024) {
        $error = 'File is too large (Maximum: 5 MB).';
    } else {
        // Check extension
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        // Check MIME type for extra security
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);

        if (!isset($allowed[$ext]) || $mime !== $allowed[$ext]) {
            $error = 'Invalid file type. Only PDF, DOCX, JPG, and PNG are allowed.';
        } else {
            // Success — move to uploads folder
            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Create a random name on disk to prevent collisions / guessing
            $storedName = bin2hex(random_bytes(16)) . '.' . $ext;

            if (move_uploaded_file($file['tmp_name'], $uploadDir . $storedName)) {
                // Save to DB
                $stmt = $pdo->prepare(
                    'INSERT INTO notes (user_id, title, subject, stored_name, original_name, file_ext, file_size)
                     VALUES (?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $_SESSION['user_id'],
                    $title,
                    $subject,
                    $storedName,
                    $file['name'],
                    $ext,
                    $file['size']
                ]);

                set_flash('ok', 'Note uploaded successfully!');
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Could not save file to disk.';
            }
        }
    }
}

require 'includes/header.php';
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
  <h1>Upload Note</h1>

  <?php if ($error): ?>
    <div class="flash err"><?= e($error); ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <div class="form-group">
      <label for="title">Title</label>
      <input type="text" name="title" id="title" required maxlength="150" value="<?= e($_POST['title'] ?? ''); ?>">
    </div>

    <div class="form-group">
      <label for="subject">Subject</label>
      <input type="text" name="subject" id="subject" required maxlength="100" value="<?= e($_POST['subject'] ?? ''); ?>">
    </div>

    <div class="form-group">
      <label for="note_file">File (PDF, DOCX, JPG, PNG — max 5 MB)</label>
      <input type="file" name="note_file" id="note_file" required>
    </div>

    <div style="margin-top: 1.5rem;">
      <button type="submit" class="btn btn-primary">Upload Note</button>
      <a href="dashboard.php" style="margin-left: 1rem; font-size: 0.9rem; color: var(--muted);">Cancel</a>
    </div>
  </form>
</div>

<?php require 'includes/footer.php'; ?>
