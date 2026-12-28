<?php
// public_html/api/master_api.php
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
        $sql = $id ? "SELECT * FROM master WHERE association_id = ?" : "SELECT * FROM master ORDER BY name ASC";
        $params = $id ? [$id] : [];
        $stmt = pdoExecute($pdo, $sql, $params);
        $result = $stmt ? ($id ? $stmt->fetch() : $stmt->fetchAll()) : [];
        http_response_code(200);
        echo json_encode(['status' => 'success', 'data' => $result]);
        break;

    case 'POST':
        if (empty($input['association_id']) || empty($input['name']) || empty($input['regno'])) { http_response_code(400); echo json_encode(['error' => 'Required fields missing.']); exit; }

        $sql = "INSERT INTO master (association_id, name, regno, batch, email, mobile_number, gender, role) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $params = [
            $input['association_id'], $input['name'], $input['regno'], 
            $input['batch'] ?? null, $input['email'] ?? null, $input['mobile_number'] ?? null, 
            $input['gender'] ?? null, $input['role'] ?? null
        ];
        
        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Member created.', 'id' => $input['association_id']]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create member (Duplicate ID/Regno likely).']);
        }
        break;

    case 'PUT':
        if (!$id || empty($input['association_id']) || empty($input['name'])) { http_response_code(400); echo json_encode(['error' => 'ID and required fields missing for update.']); exit; }

        $sql = "UPDATE master SET association_id=?, name=?, regno=?, batch=?, email=?, mobile_number=?, gender=?, role=? WHERE association_id=?";
        $params = [
            $input['association_id'], $input['name'], $input['regno'], 
            $input['batch'] ?? null, $input['email'] ?? null, $input['mobile_number'] ?? null, 
            $input['gender'] ?? null, $input['role'] ?? null, $id // Use original ID in WHERE clause
        ];

        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Member updated.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update member.']);
        }
        break;

    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(['error' => 'Association ID required for delete.']); exit; }
        
        $sql = "DELETE FROM master WHERE association_id = ?";
        if (pdoExecute($pdo, $sql, [$id])) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Member deleted.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete member.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}