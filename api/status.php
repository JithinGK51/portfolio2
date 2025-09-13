<?php
/**
 * API Status Endpoint
 * Provides API health and system information
 */

require_once '../config/database.php';
require_once '../includes/functions.php';

try {
    // Test database connection
    $pdo = getDBConnection();
    
    // Get system stats
    $stats = [
        'database' => 'connected',
        'timestamp' => date('Y-m-d H:i:s'),
        'timezone' => date_default_timezone_get(),
        'php_version' => PHP_VERSION,
        'server_time' => time()
    ];
    
    // Get secret keys count
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM secret_keys WHERE is_active = 1");
    $stmt->execute();
    $stats['active_secret_keys'] = (int)$stmt->fetchColumn();
    
    // Get users count
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users");
    $stmt->execute();
    $stats['total_users'] = (int)$stmt->fetchColumn();
    
    // Get expired keys count
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM secret_keys WHERE expires_at < NOW() AND is_active = 1");
    $stmt->execute();
    $stats['expired_keys'] = (int)$stmt->fetchColumn();
    
    // Get recent keys (last 7 days)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM secret_keys 
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    ");
    $stmt->execute();
    $stats['keys_created_this_week'] = (int)$stmt->fetchColumn();
    
    // API endpoints info
    $endpoints = [
        'secret-keys' => [
            'GET' => 'Retrieve all active secret keys',
            'POST' => 'Create new secret key',
            'PUT' => 'Reactivate secret key (requires id parameter)',
            'DELETE' => 'Deactivate secret key (requires id parameter)'
        ],
        'auth' => [
            'POST /verify' => 'Verify secret key validity',
            'POST /login' => 'Admin authentication',
            'POST /logout' => 'Admin logout'
        ],
        'status' => [
            'GET' => 'API health and system information'
        ]
    ];
    
    echo json_encode([
        'success' => true,
        'api_name' => 'Portfolio Secret Keys API',
        'version' => '1.0.0',
        'status' => 'operational',
        'stats' => $stats,
        'endpoints' => $endpoints,
        'documentation' => [
            'base_url' => '/portfolio/api',
            'authentication' => 'Session-based for admin operations',
            'response_format' => 'JSON',
            'cors_enabled' => true
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'status' => 'error',
        'message' => 'API is experiencing issues: ' . $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}
?>
