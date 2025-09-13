<?php
/**
 * Secret Keys API Endpoint
 * Handles all secret key operations
 */

// Set headers for API response
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../config/database.php';
require_once '../includes/functions.php';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Get request data
$input = json_decode(file_get_contents('php://input'), true);
$queryParams = $_GET;

try {
    switch ($method) {
        case 'GET':
            // Get all active secret keys
            $keys = getActiveSecretKeys();
            
            // Format response
            $formattedKeys = array_map(function($key) {
                return [
                    'id' => (int)$key['id'],
                    'key_value' => $key['key_value'],
                    'is_active' => (bool)$key['is_active'],
                    'created_at' => $key['created_at'],
                    'expires_at' => $key['expires_at'],
                    'days_remaining' => ceil((strtotime($key['expires_at']) - time()) / (24 * 60 * 60))
                ];
            }, $keys);
            
            echo json_encode([
                'success' => true,
                'data' => $formattedKeys,
                'count' => count($formattedKeys),
                'message' => 'Secret keys retrieved successfully',
                'timestamp' => date('Y-m-d H:i:s'),
                'api_version' => '1.0.0'
            ], JSON_PRETTY_PRINT);
            break;
            
        case 'POST':
            // Create new secret key
            $keyValue = createSecretKey();
            
            if ($keyValue) {
                // Get the created key details
                $pdo = getDBConnection();
                $stmt = $pdo->prepare("
                    SELECT * FROM secret_keys 
                    WHERE key_value = ? 
                    ORDER BY created_at DESC 
                    LIMIT 1
                ");
                $stmt->execute([$keyValue]);
                $newKey = $stmt->fetch();
                
                echo json_encode([
                    'success' => true,
                    'data' => [
                        'id' => (int)$newKey['id'],
                        'key_value' => $newKey['key_value'],
                        'is_active' => (bool)$newKey['is_active'],
                        'created_at' => $newKey['created_at'],
                        'expires_at' => $newKey['expires_at'],
                        'days_remaining' => ceil((strtotime($newKey['expires_at']) - time()) / (24 * 60 * 60))
                    ],
                    'message' => 'Secret key created successfully',
                    'timestamp' => date('Y-m-d H:i:s'),
                    'api_version' => '1.0.0'
                ], JSON_PRETTY_PRINT);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to create secret key',
                    'timestamp' => date('Y-m-d H:i:s'),
                    'api_version' => '1.0.0'
                ], JSON_PRETTY_PRINT);
            }
            break;
            
        case 'PUT':
            // Update secret key (reactivate)
            $keyId = $queryParams['id'] ?? null;
            
            if (!$keyId) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Key ID is required',
                    'timestamp' => date('Y-m-d H:i:s'),
                    'api_version' => '1.0.0'
                ], JSON_PRETTY_PRINT);
                break;
            }
            
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("
                UPDATE secret_keys 
                SET is_active = 1, expires_at = DATE_ADD(NOW(), INTERVAL 7 DAY)
                WHERE id = ?
            ");
            $result = $stmt->execute([$keyId]);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Secret key reactivated successfully',
                    'key_id' => (int)$keyId,
                    'timestamp' => date('Y-m-d H:i:s'),
                    'api_version' => '1.0.0'
                ], JSON_PRETTY_PRINT);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to reactivate secret key',
                    'timestamp' => date('Y-m-d H:i:s'),
                    'api_version' => '1.0.0'
                ], JSON_PRETTY_PRINT);
            }
            break;
            
        case 'DELETE':
            // Deactivate secret key
            $keyId = $queryParams['id'] ?? null;
            
            if (!$keyId) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Key ID is required',
                    'timestamp' => date('Y-m-d H:i:s'),
                    'api_version' => '1.0.0'
                ], JSON_PRETTY_PRINT);
                break;
            }
            
            if (deactivateSecretKey($keyId)) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Secret key deactivated successfully',
                    'key_id' => (int)$keyId,
                    'timestamp' => date('Y-m-d H:i:s'),
                    'api_version' => '1.0.0'
                ], JSON_PRETTY_PRINT);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to deactivate secret key',
                    'timestamp' => date('Y-m-d H:i:s'),
                    'api_version' => '1.0.0'
                ], JSON_PRETTY_PRINT);
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Method not allowed',
                'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE'],
                'timestamp' => date('Y-m-d H:i:s'),
                'api_version' => '1.0.0'
            ], JSON_PRETTY_PRINT);
            break;
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s'),
        'api_version' => '1.0.0'
    ], JSON_PRETTY_PRINT);
}
?>
