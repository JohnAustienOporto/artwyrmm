<?php
session_start();
header('Content-Type: application/json');

$response = [
    'logged_in' => isset($_SESSION['user_id']),
];
if ($response['logged_in']) {
    $response['username'] = $_SESSION['username'] ?? null;
    $response['email'] = $_SESSION['email'] ?? null;
}

echo json_encode($response);
