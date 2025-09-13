<?php
/**
 * Authentication API Endpoint
 * Handles authentication and verification
 */

require_once '../config/database.php';
require_once '../includes/functions.php';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/portfolio/api/auth', '', $path);
$path = ltrim($path, '/');

try {
    switch ($path) {
        case 'verify':
        case 'verify/':
            // Verify secret key
            if ($method !== 'POST') {
                http_response_code(405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method not allowed'
                ]);
                break;
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            $keyValue = $input['key'] ?? $_POST['key'] ?? null;
            
            if (!$keyValue) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Secret key is required'
                ]);
                break;
            }
            
            $isValid = validateSecretKey($keyValue);
            
            if ($isValid) {
                // Get key details
                $pdo = getDBConnection();
                $stmt = $pdo->prepare("
                    SELECT * FROM secret_keys 
                    WHERE key_value = ? AND is_active = 1 AND expires_at > NOW()
                ");
                $stmt->execute([$keyValue]);
                $key = $stmt->fetch();
                
                echo json_encode([
                    'success' => true,
                    'valid' => true,
                    'data' => [
                        'id' => (int)$key['id'],
                        'key_value' => $key['key_value'],
                        'expires_at' => $key['expires_at'],
                        'days_remaining' => ceil((strtotime($key['expires_at']) - time()) / (24 * 60 * 60))
                    ],
                    'message' => 'Secret key is valid'
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'valid' => false,
                    'message' => 'Secret key is invalid or expired'
                ]);
            }
            break;
            
        case 'login':
        case 'login/':
            // Admin login
            if ($method !== 'POST') {
                http_response_code(405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method not allowed'
                ]);
                break;
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            $email = $input['email'] ?? $_POST['email'] ?? null;
            $password = $input['password'] ?? $_POST['password'] ?? null;
            $secretKey = $input['secret_key'] ?? $_POST['secret_key'] ?? null;
            
            // Check if secret key is provided for direct login
            if (!empty($secretKey)) {
                if (validateSecretKey($secretKey)) {
                    // Start session
                    session_start();
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = 1; // Default admin ID
                    $_SESSION['admin_email'] = 'admin@portfolio.com';
                    $_SESSION['login_time'] = time();
                    
                    echo json_encode([
                        'success' => true,
                        'data' => [
                            'user_id' => 1,
                            'email' => 'admin@portfolio.com',
                            'login_time' => date('Y-m-d H:i:s'),
                            'login_method' => 'secret_key'
                        ],
                        'message' => 'Login successful with secret key'
                    ]);
                } else {
                    http_response_code(401);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Invalid secret key'
                    ]);
                }
            } elseif (!$email || !$password) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Email and password are required, or provide secret key'
                ]);
            } else {
                $user = authenticateAdmin($email, $password);
                
                if ($user) {
                    // Start session
                    session_start();
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_email'] = $user['email'];
                    $_SESSION['login_time'] = time();
                    
                    echo json_encode([
                        'success' => true,
                        'data' => [
                            'user_id' => (int)$user['id'],
                            'email' => $user['email'],
                            'login_time' => date('Y-m-d H:i:s'),
                            'login_method' => 'password'
                        ],
                        'message' => 'Login successful'
                    ]);
                } else {
                    http_response_code(401);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Invalid credentials'
                    ]);
                }
            }
            break;
            
        case 'logout':
        case 'logout/':
            // Admin logout
            if ($method !== 'POST') {
                http_response_code(405);
                echo json_encode([
                    'success' => false,
                    'message' => 'Method not allowed'
                ]);
                break;
            }
            
            session_start();
            session_destroy();
            
            echo json_encode([
                'success' => true,
                'message' => 'Logout successful'
            ]);
            break;
            
        default:
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Authentication endpoint not found',
                'available_endpoints' => [
                    'POST /api/auth/verify' => 'Verify secret key',
                    'POST /api/auth/login' => 'Admin login',
                    'POST /api/auth/logout' => 'Admin logout'
                ]
            ]);
            break;
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>
