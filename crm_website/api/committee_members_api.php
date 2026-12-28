<?php
// public_html/api/committee_members_api.php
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
$cid = $_GET['cid'] ?? null; // Committee ID
$aid = $_GET['aid'] ?? null; // Association ID
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        $sql = "SELECT cm.*, c.committee_name, m.name AS member_name 
                FROM committee_members cm
                JOIN committees c ON cm.committee_id = c.committee_id
                JOIN master m ON cm.association_id = m.association_id";
        $params = [];
        $where = [];

        if ($cid) { $where[] = "cm.committee_id = ?"; $params[] = $cid; }
        if ($aid) { $where[] = "cm.association_id = ?"; $params[] = $aid; }
        if (!empty($where)) { $sql .= " WHERE " . implode(' AND ', $where); }
        
        $sql .= " ORDER BY c.committee_name, cm.year DESC";
        $stmt = pdoExecute($pdo, $sql, $params);
        
        http_response_code(200);
        echo json_encode(['status' => 'success', 'data' => $stmt ? $stmt->fetchAll() : []]);
        break;

    case 'POST':
        if (empty($input['committee_id']) || empty($input['association_id'])) { http_response_code(400); echo json_encode(['error' => 'Committee ID and Association ID are required.']); exit; }

        $sql = "INSERT INTO committee_members (committee_id, association_id, role, year, academic_year) VALUES (?, ?, ?, ?, ?)";
        $params = [
            $input['committee_id'], $input['association_id'], 
            $input['role'] ?? null, $input['year'] ?? date('Y'), $input['academic_year'] ?? null
        ];
        
        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Role assigned.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to assign role (PK conflict likely).']);
        }
        break;

    case 'PUT':
        if (!$cid || !$aid || empty($input['role'])) { http_response_code(400); echo json_encode(['error' => 'PK (cid, aid) and Role required for update.']); exit; }

        $sql = "UPDATE committee_members SET role=?, year=?, academic_year=? WHERE committee_id=? AND association_id=?";
        $params = [
            $input['role'], $input['year'] ?? date('Y'), $input['academic_year'] ?? null, $cid, $aid
        ];

        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Role updated.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update role.']);
        }
        break;

    case 'DELETE':
        if (!$cid || !$aid) { http_response_code(400); echo json_encode(['error' => 'PK (cid, aid) required for delete.']); exit; }
        
        $sql = "DELETE FROM committee_members WHERE committee_id = ? AND association_id = ?";
        if (pdoExecute($pdo, $sql, [$cid, $aid])) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Role unassigned.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to unassign role.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}