cea<?php
/**
 * Secret Key Auto-Generation Script
 * This script should be run via cron job every 7 days
 * Example cron: 0 0 * * 0 php /path/to/portfolio/admin/generate_secret_key_cron.php
 */

require_once '../config/database.php';
require_once '../includes/functions.php';

// Log the execution
error_log("Secret key generation cron job started at " . date('Y-m-d H:i:s'));

try {
    // Check if we need to generate a new key
    $pdo = getDBConnection();
    
    // Get the most recent active key
    $stmt = $pdo->prepare("
        SELECT * FROM secret_keys 
        WHERE is_active = 1 
        ORDER BY created_at DESC 
        LIMIT 1
    ");
    $stmt->execute();
    $latestKey = $stmt->fetch();
    
    if ($latestKey) {
        $daysSinceCreation = (time() - strtotime($latestKey['created_at'])) / (24 * 60 * 60);
        
        if ($daysSinceCreation >= 7) {
            // Generate new key
            $newKey = createSecretKey();
            if ($newKey) {
                error_log("New secret key generated: $newKey");
                echo "SUCCESS: New secret key generated - $newKey\n";
            } else {
                error_log("Failed to generate new secret key");
                echo "ERROR: Failed to generate new secret key\n";
            }
        } else {
            $remainingDays = 7 - $daysSinceCreation;
            error_log("No new key needed. Current key expires in $remainingDays days");
            echo "INFO: Current key is still valid for $remainingDays more days\n";
        }
    } else {
        // No active keys, create one
        $newKey = createSecretKey();
        if ($newKey) {
            error_log("First secret key generated: $newKey");
            echo "SUCCESS: First secret key generated - $newKey\n";
        } else {
            error_log("Failed to generate first secret key");
            echo "ERROR: Failed to generate first secret key\n";
        }
    }
    
    // Clean up expired keys
    $stmt = $pdo->prepare("
        UPDATE secret_keys 
        SET is_active = 0 
        WHERE expires_at < NOW() AND is_active = 1
    ");
    $stmt->execute();
    $expiredCount = $stmt->rowCount();
    
    if ($expiredCount > 0) {
        error_log("Deactivated $expiredCount expired secret keys");
        echo "INFO: Deactivated $expiredCount expired secret keys\n";
    }
    
} catch (Exception $e) {
    error_log("Secret key generation cron error: " . $e->getMessage());
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}

error_log("Secret key generation cron job completed at " . date('Y-m-d H:i:s'));
echo "SUCCESS: Secret key generation cron job completed\n";
?>
