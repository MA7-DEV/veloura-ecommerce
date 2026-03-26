<?php
session_start();
header('Content-Type: application/json');

$response = [
    'logged_in' => isset($_SESSION['user_id']),
    'role' => $_SESSION['user_role'] ?? null,
    'name' => $_SESSION['user_name'] ?? null
];

echo json_encode($response);
?>