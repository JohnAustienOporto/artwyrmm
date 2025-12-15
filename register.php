<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm-password'] ?? '';

$errors = [];
if ($username === '' || !preg_match('/^[A-Za-z0-9_\-\.]{3,50}$/', $username)) {
    $errors[] = 'Invalid username (3-50 chars, letters, numbers, _-. allowed).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email address.';
}
if (strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters.';
}
if ($password !== $confirm) {
    $errors[] = 'Passwords do not match.';
}

try {
    $pdo = get_pdo();
    $pdo->exec('USE `' . DB_NAME . '`');

    if (empty($errors)) {
        // Check uniqueness
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1');
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            $errors[] = 'Email or username already taken.';
        }
    }

    if (!empty($errors)) {
        http_response_code(400);
        echo '<h1>Sign up error</h1><ul>';
        foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>';
        echo '</ul><p><a href="join.html">Go back</a></p>';
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (?,?,?)');
    $ins->execute([$username, $email, $hash]);

    header('Location: login.html?signup=success');
    exit;
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Server error</h1>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
