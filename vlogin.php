<?php
session_start();
require_once 'conf.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    try {
        // Use the correct column name that exists in your database
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        // If email column doesn't exist, use the actual column name like:
        // $sql = "SELECT * FROM users WHERE username = :email LIMIT 1";
        
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email=:email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            echo json_encode(['success' => true, 'message' => 'Login successful']);
            } else {
            // Login failed
            echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
        }
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
}
?>