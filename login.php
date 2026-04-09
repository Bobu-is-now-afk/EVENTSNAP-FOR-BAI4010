<?php

header('Content-Type: application/json');
require_once 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Please enter both email and password.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();


        if ($user && password_verify($password, $user['password'])) {
            

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            try {
                $log_sql = "INSERT INTO login_records (user_id, ip_address) VALUES (?, ?)";
                $log_stmt = $pdo->prepare($log_sql);

                $log_stmt->execute([$user['id'], $_SERVER['REMOTE_ADDR']]);
            } catch (PDOException $e) {
   
                error_log("Failed to record login: " . $e->getMessage());
            }


            echo json_encode([
                'success' => true, 
                'message' => 'Login successful',
                'user' => ['username' => $user['username']]
            ]);

        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
        }

    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>