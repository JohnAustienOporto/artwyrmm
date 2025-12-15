<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];
if ($name === '' || strlen($name) > 100) $errors[] = 'Please enter your name (max 100 chars).';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
if ($subject === '' || strlen($subject) > 200) $errors[] = 'Please enter a subject (max 200 chars).';
if ($message === '') $errors[] = 'Please enter a message.';

try {
    $pdo = get_pdo();
    $pdo->exec('USE `' . DB_NAME . '`');

    if (!empty($errors)) {
        http_response_code(400);
        echo '<h1>Contact error</h1><ul>';
        foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>';
        echo '</ul><p><a href="contact.html">Go back</a></p>';
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, subject, message) VALUES (?,?,?,?)');
    $stmt->execute([$name, $email, $subject, $message]);

    echo '<h1>Thank you!</h1><p>Your message has been received.</p><p><a href="index.html">Return home</a></p>';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Server error</h1>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
