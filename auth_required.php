<?php
// Include this file at the very top of any PHP page that requires login
// Example:
// <?php require_once __DIR__ . '/auth_required.php'; ?>
// ... rest of your page

session_start();
if (!isset($_SESSION['user_id'])) {
    // Redirect anonymous users to login page
    header('Location: login.html');
    exit;
}
