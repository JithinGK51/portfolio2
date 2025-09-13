<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

try {
    $count = cleanupOrphanedImages();
    
    echo json_encode([
        'success' => true,
        'count' => $count,
        'message' => "Successfully removed $count orphaned images"
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'count' => 0,
        'message' => $e->getMessage()
    ]);
}
?>
