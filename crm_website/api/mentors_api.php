<?php
// public_html/api/mentors_api.php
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
        $sql = "SELECT m.*, c.committee_name 
                FROM mentors m 
                LEFT JOIN committees c ON m.committee_id = c.committee_id";
        $params = [];
        if ($id) { $sql .= " WHERE m.mentor_id = ?"; $params[] = $id; }
        $sql .= " ORDER BY m.mentor_name ASC";
        
        $stmt = pdoExecute($pdo, $sql, $params);
        $result = $stmt ? ($id ? $stmt->fetch() : $stmt->fetchAll()) : [];
        
        http_response_code(200);
        echo json_encode(['status' => 'success', 'data' => $result]);
        break;

    case 'POST':
        if (empty($input['association_id']) || empty($input['mentor_name'])) { http_response_code(400); echo json_encode(['error' => 'Association ID and Name are required.']); exit; }

        $sql = "INSERT INTO mentors (association_id, mentor_name, role, committee_id, profile_img_url) VALUES (?, ?, ?, ?, ?)";
        $params = [
            $input['association_id'], $input['mentor_name'], 
            $input['role'] ?? null, $input['committee_id'] ?? null, // NEW FIELD
            $input['profile_img_url'] ?? null
        ];
        
        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Mentor created.', 'id' => $pdo->lastInsertId()]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create mentor (Duplicate ID likely).']);
        }
        break;

    case 'PUT':
        if (!$id || empty($input['association_id']) || empty($input['mentor_name'])) { http_response_code(400); echo json_encode(['error' => 'ID and required fields missing for update.']); exit; }

        $sql = "UPDATE mentors SET association_id=?, mentor_name=?, role=?, committee_id=?, profile_img_url=? WHERE mentor_id=?";
        $params = [
            $input['association_id'], $input['mentor_name'], 
            $input['role'] ?? null, $input['committee_id'] ?? null, // NEW FIELD
            $input['profile_img_url'] ?? null, $id
        ];

        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Mentor updated.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update mentor.']);
        }
        break;

    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(['error' => 'Mentor ID required for delete.']); exit; }
        
        $sql = "DELETE FROM mentors WHERE mentor_id = ?";
        if (pdoExecute($pdo, $sql, [$id])) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Mentor deleted.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete mentor.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}