<?php
// api/public_contact_api.php — Fixed table name (contact_submissions) + validation
require_once '../includes/config.php';

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not supported']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$name    = trim($data['name'] ?? '');
$email   = trim($data['email'] ?? '');
$mobile  = trim($data['mobile'] ?? '');
$reason  = trim($data['reason_type'] ?? ($data['batch'] ?? 'General'));
$subject = trim($data['subject'] ?? 'Website Inquiry');
$message = trim($data['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Name, email, and message are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Please enter a valid email address.']);
    exit;
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO contact_submissions (name, email, mobile, reason_type, subject, message)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([$name, $email, $mobile, $reason, $subject, $message]);

    http_response_code(201);
    echo json_encode([
        'success' => true,
        'status'  => 'success',
        'id'      => (int)$pdo->lastInsertId(),
        'message' => 'Message received successfully! We will get back to you soon.',
    ]);
} catch (PDOException $e) {
    error_log('Public Contact API Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'status' => 'error', 'message' => 'Database error during submission.']);
}
