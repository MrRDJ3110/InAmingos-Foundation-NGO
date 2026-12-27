<?php
/**
 * index.php
 * -------------------------------------------------------------
 * Landing page. Redirects to dashboard if logged in,
 * or login page if not.
 */
require_once 'includes/functions.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
