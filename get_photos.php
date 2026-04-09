<?php

header('Content-Type: application/json');
require_once 'db_connect.php';

$event_id = $_GET['event_id'] ?? null;

if (!$event_id) {
    echo json_encode(['success' => false, 'message' => 'Event ID required']);
    exit;
}

try {

    $sql = "SELECT p.*, u.username 
            FROM photos p 
            JOIN users u ON p.user_id = u.id 
            WHERE p.event_id = ? 
            ORDER BY p.uploaded_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$event_id]);
    $photos = $stmt->fetchAll();

    echo json_encode(['success' => true, 'photos' => $photos]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>