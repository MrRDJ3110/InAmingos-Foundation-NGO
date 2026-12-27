<?php
/**
 * config/db.php
 * -------------------------------------------------------------
 * Database connection + session start.
 * Every other page includes this file first.
 *
 * XAMPP default: MySQL root user, no password.
 */

// --- Start the session (one call per page, before any output) ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Database settings (XAMPP default) ---
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';          // XAMPP's root has an empty password
$DB_NAME = 'notes_share';

// --- Connect using PDO (prepared statements come from here) ---
try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            // Throw real exceptions so we can catch errors nicely
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            // Always use real strings, never emulate (keeps us safe)
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}
