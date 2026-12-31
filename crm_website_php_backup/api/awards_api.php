<?php
// public_html/api/awards_api.php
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
        $sql = "SELECT a.award_id, a.award_name, a.award_description, a.year, a.profile_img_url, 
                       m.name AS recipient_name, c.committee_name
                FROM awards a
                LEFT JOIN master m ON a.association_id = m.association_id
                LEFT JOIN committees c ON a.committee_id = c.committee_id";
        $params = [];
        if ($id) { $sql .= " WHERE a.award_id = ?"; $params[] = $id; }
        $sql .= " ORDER BY a.year DESC, a.award_name ASC";
        
        $stmt = pdoExecute($pdo, $sql, $params);
        $result = $stmt ? ($id ? $stmt->fetch() : $stmt->fetchAll()) : [];

        // Prepend BASE_URL for public files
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
        if (empty($input['award_name'])) { http_response_code(400); echo json_encode(['error' => 'Award name is required.']); exit; }

        $sql = "INSERT INTO awards (association_id, committee_id, award_name, award_description, year, profile_img_url) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $params = [
            $input['association_id'] ?? null, $input['committee_id'] ?? null, 
            $input['award_name'], $input['award_description'] ?? null, 
            $input['year'] ?? date('Y'), $input['profile_img_url'] ?? null
        ];
        
        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Award created.', 'id' => $pdo->lastInsertId()]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create award.']);
        }
        break;

    case 'PUT':
        if (!$id || empty($input['award_name'])) { http_response_code(400); echo json_encode(['error' => 'ID and name required for update.']); exit; }

        $sql = "UPDATE awards SET association_id=?, committee_id=?, award_name=?, award_description=?, year=?, profile_img_url=? WHERE award_id=?";
        $params = [
            $input['association_id'] ?? null, $input['committee_id'] ?? null, 
            $input['award_name'], $input['award_description'] ?? null, 
            $input['year'] ?? date('Y'), $input['profile_img_url'] ?? null, $id
        ];

        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Award updated.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update award.']);
        }
        break;

    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(['error' => 'Award ID required for delete.']); exit; }
        
        $sql = "DELETE FROM awards WHERE award_id = ?";
        if (pdoExecute($pdo, $sql, [$id])) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Award deleted.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete award.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}