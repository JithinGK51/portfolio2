<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

// Validate input
if (empty($name) || empty($email) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all fields']);
    exit();
}

if (!validateEmail($email)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
    exit();
}

// Sanitize input
$name = sanitizeInput($name);
$email = sanitizeInput($email);
$message = sanitizeInput($message);

// Save to database
if (addMessage($name, $email, $message)) {
    // Send email notification (if PHPMailer is available)
    $emailSent = sendEmailNotification($name, $email, $message);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Message sent successfully!',
        'email_sent' => $emailSent
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to send message. Please try again.']);
}

function sendEmailNotification($name, $email, $message) {
    try {
        // Get admin email from profile
        $profile = getProfileData();
        $adminEmail = $profile['email'] ?? 'admin@portfolio.com';
        
        $subject = "New Contact Form Message from Portfolio";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        $emailBody = "
        <html>
        <body>
            <h2>New Contact Form Message</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Message:</strong></p>
            <p>" . nl2br(htmlspecialchars($message)) . "</p>
            <hr>
            <p><em>This message was sent from your portfolio website contact form.</em></p>
        </body>
        </html>
        ";
        
        return mail($adminEmail, $subject, $emailBody, $headers);
    } catch (Exception $e) {
        error_log("Email sending failed: " . $e->getMessage());
        return false;
    }
}
