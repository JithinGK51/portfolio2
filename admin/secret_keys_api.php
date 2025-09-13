<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // Get all active secret keys
        $keys = getActiveSecretKeys();
        echo json_encode([
            'success' => true,
            'keys' => $keys
        ]);
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'create') {
            // Create new secret key
            $keyValue = createSecretKey();
            if ($keyValue) {
                echo json_encode([
                    'success' => true,
                    'key' => $keyValue,
                    'message' => 'Secret key created successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to create secret key'
                ]);
            }
        } elseif ($action === 'deactivate') {
            // Deactivate secret key
            $keyId = $_POST['key_id'] ?? 0;
            if (deactivateSecretKey($keyId)) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Secret key deactivated successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to deactivate secret key'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid action'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Method not allowed'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>
