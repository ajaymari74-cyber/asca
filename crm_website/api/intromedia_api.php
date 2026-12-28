<?php
// public_html/api/intromedia_api.php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';

$is_admin_request = isAuthenticated();
if (!$is_admin_request && in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'DELETE'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Authentication required for CRUD operations.']);
    exit;
}

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        // ADMIN READ (all) OR PUBLIC READ (active only)
        $sql = (!$is_admin_request && !$id) 
            ? "SELECT file_url, file_type, title, subtitle FROM intromedia WHERE is_active = 1 ORDER BY display_order ASC" 
            : ($id ? "SELECT * FROM intromedia WHERE intro_id = ?" : "SELECT * FROM intromedia ORDER BY display_order ASC");
        $params = $id ? [$id] : [];
        
        $stmt = pdoExecute($pdo, $sql, $params);
        $result = $stmt ? ($id ? $stmt->fetch() : $stmt->fetchAll()) : [];

        // Prepend BASE_URL for public files
        if (!$is_admin_request || $id) {
            foreach ($result as &$item) {
                if (isset($item['file_url']) && !empty($item['file_url'])) { $item['file_url'] = BASE_URL . $item['file_url']; }
            }
            if (!$id) unset($item);
        }

        http_response_code(200);
        echo json_encode(['status' => 'success', 'data' => $result]);
        break;

    case 'POST':
        if (empty($input['file_url'])) { http_response_code(400); echo json_encode(['error' => 'File URL is required.']); exit; }

        $sql = "INSERT INTO intromedia (file_url, file_type, title, subtitle, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?)";
        $params = [
            $input['file_url'], $input['file_type'] ?? 'image', $input['title'] ?? null,
            $input['subtitle'] ?? null, $input['display_order'] ?? 0, $input['is_active'] ?? 1
        ];

        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Media created.', 'id' => $pdo->lastInsertId()]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create media item.']);
        }
        break;

    case 'PUT':
        if (!$id || empty($input['file_url'])) { http_response_code(400); echo json_encode(['error' => 'ID and file_url required for update.']); exit; }

        $sql = "UPDATE intromedia SET file_url=?, file_type=?, title=?, subtitle=?, display_order=?, is_active=? WHERE intro_id=?";
        $params = [
            $input['file_url'], $input['file_type'] ?? 'image', $input['title'] ?? null,
            $input['subtitle'] ?? null, $input['display_order'] ?? 0, $input['is_active'] ?? 1, $id
        ];

        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Media updated.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update media.']);
        }
        break;

    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(['error' => 'Media ID required for delete.']); exit; }
        
        $sql = "DELETE FROM intromedia WHERE intro_id = ?";
        if (pdoExecute($pdo, $sql, [$id])) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Media deleted.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete media.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}