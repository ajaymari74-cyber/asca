<?php
// public_html/api/announcements_api.php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';

if (!isAuthenticated()) { 
    http_response_code(401); 
    echo json_encode(['error' => 'Authentication required']); 
    exit;
}

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        $sql = $id ? "SELECT * FROM announcements WHERE announcement_id = ?" : "SELECT * FROM announcements ORDER BY date DESC, created_at DESC";
        $params = $id ? [$id] : [];
        $stmt = pdoExecute($pdo, $sql, $params);
        $result = $stmt ? ($id ? $stmt->fetch() : $stmt->fetchAll()) : [];
        http_response_code(200);
        echo json_encode(['status' => 'success', 'data' => $result]);
        break;

    case 'POST':
        if (empty($input['message']) || empty($input['date'])) { http_response_code(400); echo json_encode(['error' => 'Message and date are required.']); exit; }

        $sql = "INSERT INTO announcements (message, date, is_active, display_order) VALUES (?, ?, ?, ?)";
        $params = [$input['message'], $input['date'], $input['is_active'] ?? 1, $input['display_order'] ?? 0];
        
        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Announcement created.', 'id' => $pdo->lastInsertId()]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create announcement.']);
        }
        break;

    case 'PUT':
        if (!$id || empty($input['message']) || empty($input['date'])) { http_response_code(400); echo json_encode(['error' => 'ID, message, and date required for update.']); exit; }

        $sql = "UPDATE announcements SET message=?, date=?, is_active=?, display_order=? WHERE announcement_id=?";
        $params = [$input['message'], $input['date'], $input['is_active'] ?? 1, $input['display_order'] ?? 0, $id];

        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Announcement updated successfully.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update announcement.']);
        }
        break;

    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(['error' => 'Announcement ID required for delete.']); exit; }
        
        $sql = "DELETE FROM announcements WHERE announcement_id = ?";
        if (pdoExecute($pdo, $sql, [$id])) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Announcement deleted successfully.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete announcement.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}