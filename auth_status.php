<?php
header('Content-Type: application/json');
session_start();

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'isLoggedIn' => true,
        'username' => $_SESSION['username']
    ]);
} else {
    echo json_encode(['isLoggedIn' => false]);
}
?>