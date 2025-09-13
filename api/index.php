<?php
/**
 * Portfolio API - Secret Keys Management
 * Main API endpoint for secret key operations
 */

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

// Get the request method and endpoint
$method = $_SERVER['REQUEST_METHOD'];
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);
$path = str_replace('/portfolio/api', '', $path);

// Remove leading slash
$path = ltrim($path, '/');

// Route the request
switch ($path) {
    case 'secret-keys':
    case 'secret-keys/':
        include 'secret-keys.php';
        break;
    
    case 'auth':
    case 'auth/':
        include 'auth.php';
        break;
    
    case 'status':
    case 'status/':
        include 'status.php';
        break;
    
    default:
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'API endpoint not found',
            'available_endpoints' => [
                'GET /api/secret-keys' => 'Get all active secret keys',
                'POST /api/secret-keys' => 'Create new secret key',
                'PUT /api/secret-keys/{id}' => 'Update secret key',
                'DELETE /api/secret-keys/{id}' => 'Deactivate secret key',
                'GET /api/auth/verify' => 'Verify authentication',
                'GET /api/status' => 'Get API status'
            ]
        ]);
        break;
}
?>
