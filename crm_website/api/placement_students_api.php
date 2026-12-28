<?php
// public_html/api/placement_students_api.php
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
        $sql = "SELECT ps.placement_id, ps.company, ps.role, ps.address, ps.year, ps.profile_img_url, 
                       m.name AS student_name, m.batch
                FROM placement_students ps
                LEFT JOIN master m ON ps.association_id = m.association_id";
        $params = [];
        if ($id) { $sql .= " WHERE ps.placement_id = ?"; $params[] = $id; }
        $sql .= " ORDER BY ps.year DESC, m.name ASC";
        
        $stmt = pdoExecute($pdo, $sql, $params);
        $result = $stmt ? ($id ? $stmt->fetch() : $stmt->fetchAll()) : [];

        if (!$is_admin_request || $id) {
            foreach ($result as &$item) {
                if (isset($item['profile_img_url']) && $item['profile_img_url']) $item['profile_img_url'] = BASE_URL . $item['profile_img_url'];
            }
            if (!$id) unset($item);
        }

        http_response_code(200);
        echo json_encode(['status' => 'success', 'data' => $result]);
        break;

    case 'POST':
        if (empty($input['company']) || empty($input['association_id'])) { http_response_code(400); echo json_encode(['error' => 'Company and Association ID are required.']); exit; }

        $sql = "INSERT INTO placement_students (association_id, company, role, address, year, profile_img_url) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $params = [
            $input['association_id'], $input['company'], $input['role'] ?? null, 
            $input['address'] ?? null, $input['year'] ?? date('Y'), $input['profile_img_url'] ?? null
        ];
        
        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Placement record created.', 'id' => $pdo->lastInsertId()]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create placement record.']);
        }
        break;

    case 'PUT':
        if (!$id || empty($input['company'])) { http_response_code(400); echo json_encode(['error' => 'ID and company required for update.']); exit; }

        $sql = "UPDATE placement_students SET association_id=?, company=?, role=?, address=?, year=?, profile_img_url=? WHERE placement_id=?";
        $params = [
            $input['association_id'] ?? null, $input['company'], $input['role'] ?? null, 
            $input['address'] ?? null, $input['year'] ?? date('Y'), $input['profile_img_url'] ?? null, $id
        ];

        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Placement record updated.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update placement record.']);
        }
        break;

    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(['error' => 'Placement ID required for delete.']); exit; }
        
        $sql = "DELETE FROM placement_students WHERE placement_id = ?";
        if (pdoExecute($pdo, $sql, [$id])) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Placement record deleted.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete placement record.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}