<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$projectId = $input['project_id'] ?? null;

if (!$projectId) {
    echo json_encode(['success' => false, 'message' => 'Project ID is required']);
    exit();
}

// Track the project click
if (trackProjectClick($projectId)) {
    echo json_encode(['success' => true, 'message' => 'Click tracked successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to track click']);
}