<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Set content type to JSON
header('Content-Type: application/json');

// Get POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validate input
if (!isset($data['name']) || !isset($data['email']) || !isset($data['message'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// Sanitize inputs
$name = htmlspecialchars(strip_tags($data['name']));
$email = filter_var($data['email'], FILTER_SANITIZE_EMAIL);
$phone = isset($data['phone']) ? htmlspecialchars(strip_tags($data['phone'])) : 'Not provided';
$message = htmlspecialchars(strip_tags($data['message']));
$timestamp = date('Y-m-d H:i:s');

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

// Create messages directory if it doesn't exist
$messagesDir = __DIR__ . '/../messages';
if (!is_dir($messagesDir)) {
    mkdir($messagesDir, 0755, true);
}

// Create a text file to save the message
$filename = $messagesDir . '/message_' . time() . '.txt';
$fileContent = "======================================\n";
$fileContent .= "Name: $name\n";
$fileContent .= "Email: $email\n";
$fileContent .= "Phone: $phone\n";
$fileContent .= "Timestamp: $timestamp\n";
$fileContent .= "======================================\n";
$fileContent .= "Message:\n";
$fileContent .= "$message\n";
$fileContent .= "======================================\n\n";

// Save the message to file
if (file_put_contents($filename, $fileContent, FILE_APPEND)) {
    // Try to send email but don't fail if it doesn't work
    $to = 'ibrahimkhan7059@gmail.com';
    $subject = 'New Portfolio Contact Form: ' . $name;
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    
    // Attempt to send email (may fail on localhost)
    @mail($to, $subject, $message, $headers);
    
    // Return success regardless of email sending
    http_response_code(200);
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you! Your message has been received. I will get back to you soon!'
    ]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save message']);
}
exit;
?>
