<?php
// public_html/api/auth_api.php
require_once '../includes/config.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];

// Input data (used mainly for external validation, not core session login)
$data = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'POST':
        // LOGIN validation (used for external tools or future token generation)
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';

        $stmt = $pdo->prepare("SELECT user_id, username, password_hash, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Credentials valid for token generation.', 'user' => [
                'user_id' => $user['user_id'],
                'username' => $user['username'],
                'role' => $user['role'],
            ]]);
        } else {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Invalid credentials.']);
        }
        break;

    case 'DELETE':
        // LOGOUT/Token Revocation Placeholder
        if (isAuthenticated()) {
            logoutUser(); // For session-based logout, though APIs usually handle tokens
        }
        http_response_code(200);
        echo json_encode(['status' => 'success', 'message' => 'Logout processed (API token revoked).']);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}