<?php
session_start();
require_once 'db_connect.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = strtoupper(trim($_POST['event_code']));

    $stmt = $pdo->prepare("SELECT id FROM events WHERE event_code = ?");
    $stmt->execute([$code]);
    $event = $stmt->fetch();

    if ($event) {
        $_SESSION['current_event_id'] = $event['id'];
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Event code not found.']);
    }
}
?>