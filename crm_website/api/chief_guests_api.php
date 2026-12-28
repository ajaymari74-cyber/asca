<?php
// public_html/api/chief_guests_api.php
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
        $sql = "SELECT cg.*, a.title AS activity_title, a.year 
                FROM chief_guests cg 
                LEFT JOIN activities a ON cg.activity_id = a.activity_id";
        $params = [];
        if ($id) { $sql .= " WHERE cg.guest_id = ?"; $params[] = $id; }
        elseif (isset($_GET['activity_id'])) { $sql .= " WHERE cg.activity_id = ?"; $params[] = $_GET['activity_id']; }
        $sql .= " ORDER BY a.year DESC, cg.name ASC";
        
        $stmt = pdoExecute($pdo, $sql, $params);
        $result = $stmt ? ($id ? $stmt->fetch() : $stmt->fetchAll()) : [];
        
        // Prepend BASE_URL for public files if it's a list view
        if (!$id) {
            foreach ($result as &$item) {
                if (isset($item['profile_img_url']) && $item['profile_img_url']) $item['profile_img_url'] = BASE_URL . $item['profile_img_url'];
            }
            unset($item);
        }

        http_response_code(200);
        echo json_encode(['status' => 'success', 'data' => $result]);
        break;

    case 'POST':
        if (empty($input['name'])) { http_response_code(400); echo json_encode(['error' => 'Name is required.']); exit; }

        $sql = "INSERT INTO chief_guests (name, role, organization, profile_img_url, activity_id) VALUES (?, ?, ?, ?, ?)";
        $params = [
            $input['name'], $input['role'] ?? null, $input['organization'] ?? null, 
            $input['profile_img_url'] ?? null, $input['activity_id'] ?? null
        ];
        
        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Chief guest created.', 'id' => $pdo->lastInsertId()]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create chief guest.']);
        }
        break;

    case 'PUT':
        if (!$id || empty($input['name'])) { http_response_code(400); echo json_encode(['error' => 'ID and name required for update.']); exit; }

        $sql = "UPDATE chief_guests SET name=?, role=?, organization=?, profile_img_url=?, activity_id=? WHERE guest_id=?";
        $params = [
            $input['name'], $input['role'] ?? null, $input['organization'] ?? null, 
            $input['profile_img_url'] ?? null, $input['activity_id'] ?? null, $id
        ];

        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Chief guest updated successfully.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update chief guest.']);
        }
        break;

    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(['error' => 'Chief Guest ID required for delete.']); exit; }
        
        $sql = "DELETE FROM chief_guests WHERE guest_id = ?";
        if (pdoExecute($pdo, $sql, [$id])) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Chief guest deleted successfully.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete chief guest.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}