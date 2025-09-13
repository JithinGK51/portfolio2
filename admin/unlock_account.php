<?php
/**
 * Account Unlock Handler
 * Handles secret key validation to unlock locked accounts
 */

session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode([
            'success' => false,
            'message' => 'Method not allowed'
        ]);
        exit();
    }

    $secretKey = trim($_POST['secret_key'] ?? '');
    
    if (empty($secretKey)) {
        echo json_encode([
            'success' => false,
            'message' => 'Secret key is required'
        ]);
        exit();
    }

    // Validate the secret key
    if (validateSecretKey($secretKey)) {
        // Reset login attempts and lockout
        $_SESSION['login_attempts'] = 0;
        $_SESSION['last_attempt'] = 0;
        
        // Log the unlock event
        error_log("Account unlocked using secret key: $secretKey at " . date('Y-m-d H:i:s'));
        
        echo json_encode([
            'success' => true,
            'message' => 'Account unlocked successfully'
        ]);
    } else {
        // Log failed unlock attempt
        error_log("Failed unlock attempt with secret key: $secretKey at " . date('Y-m-d H:i:s'));
        
        echo json_encode([
            'success' => false,
            'message' => 'Invalid or expired secret key'
        ]);
    }
    
} catch (Exception $e) {
    error_log("Unlock account error: " . $e->getMessage());
    
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>
