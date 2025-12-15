<?php
require_once __DIR__ . '/config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

try {
    $pdo = get_pdo();
    $pdo->exec('USE `' . DB_NAME . '`');

    $stmt = $pdo->prepare('SELECT id, username, email, password_hash FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        http_response_code(401);
        echo '<h1>Login failed</h1><p>Invalid email or password.</p><p><a href="login.html">Go back</a></p>';
        exit;
    }

    // Set session
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];

    header('Location: index.html');
    exit;
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Server error</h1>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
