<?php
// public_html/api/committees_api.php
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
        $sql = $id ? "SELECT * FROM committees WHERE committee_id = ?" : "SELECT * FROM committees ORDER BY committee_name ASC";
        $params = $id ? [$id] : [];
        $stmt = pdoExecute($pdo, $sql, $params);
        $result = $stmt ? ($id ? $stmt->fetch() : $stmt->fetchAll()) : [];
        http_response_code(200);
        echo json_encode(['status' => 'success', 'data' => $result]);
        break;

    case 'POST':
        if (empty($input['committee_name'])) { http_response_code(400); echo json_encode(['error' => 'Committee name is required.']); exit; }

        $sql = "INSERT INTO committees (committee_name, committee_description, committee_img_url) VALUES (?, ?, ?)";
        $params = [$input['committee_name'], $input['committee_description'] ?? null, $input['committee_img_url'] ?? null];
        
        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Committee created.', 'id' => $pdo->lastInsertId()]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create committee (Duplicate name likely).']);
        }
        break;

    case 'PUT':
        if (!$id || empty($input['committee_name'])) { http_response_code(400); echo json_encode(['error' => 'ID and name required for update.']); exit; }

        $sql = "UPDATE committees SET committee_name=?, committee_description=?, committee_img_url=? WHERE committee_id=?";
        $params = [$input['committee_name'], $input['committee_description'] ?? null, $input['committee_img_url'] ?? null, $id];

        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Committee updated.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update committee.']);
        }
        break;

    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(['error' => 'Committee ID required for delete.']); exit; }
        
        $sql = "DELETE FROM committees WHERE committee_id = ?";
        if (pdoExecute($pdo, $sql, [$id])) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Committee deleted.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete committee.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}