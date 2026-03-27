<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!isset($data['name']) || !isset($data['email']) || !isset($data['message'])) {
    echo json_encode(['success' => false, 'message' => 'Missing fields']);
    exit;
}

$name = htmlspecialchars($data['name']);
$email = htmlspecialchars($data['email']);
$phone = htmlspecialchars($data['phone'] ?? '');
$message = htmlspecialchars($data['message']);
$timestamp = date('Y-m-d H:i:s');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email']);
    exit;
}

$messagesDir = __DIR__ . '/messages';
if (!is_dir($messagesDir)) {
    mkdir($messagesDir, 0755, true);
}

$filename = $messagesDir . '/messages.json';
$newMessage = [
    'timestamp' => $timestamp,
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'message' => $message
];

$messages = [];
if (file_exists($filename)) {
    $content = file_get_contents($filename);
    $messages = json_decode($content, true) ?? [];
}

$messages[] = $newMessage;

if (file_put_contents($filename, json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    // Try to send email
    $to = 'ibrahimkhan7059@gmail.com';
    $subject = 'Portfolio Contact: ' . $name;
    $headers = "From: $email\r\nReply-To: $email\r\n";
    @mail($to, $subject, "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message", $headers);
    
    echo json_encode(['success' => true, 'message' => 'Message received! Thank you for contacting me.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save message']);
}
exit;
?>
