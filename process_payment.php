<?php
session_start();
require_once 'db_connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_name = $_POST['event_name'];
    $event_code = strtoupper(substr(md5(time()), 0, 6)); 
    $card_num = $_POST['card_number']; 

    usleep(500000); 

    // Simulation: Any card starting with "4" succeeds (Visa) (Suggested by AI)
    if (str_starts_with($card_num, '4') || strlen($card_num) >= 16) {
        try {
            $sql = "INSERT INTO events (creator_id, event_name, event_code, payment_status, amount_paid, transaction_ref) 
                    VALUES (?, ?, ?, 'paid', 99.00, ?)";
            $stmt = $pdo->prepare($sql);
            $ref = "TXN-" . time();
            $stmt->execute([$_SESSION['user_id'], $event_name, $event_code, $ref]);

            echo json_encode([
                'success' => true, 
                'message' => 'Payment Successful!',
                'event_code' => $event_code
            ]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'DB Error']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Payment Declined. Use a card starting with 4.']);
    }
}