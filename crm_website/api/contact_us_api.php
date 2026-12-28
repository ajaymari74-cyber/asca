<?php
// api/contact_us_api.php — Fixed table name (contact_submissions) & PK (id)
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';

header('Content-Type: application/json; charset=UTF-8');
if (!isAuthenticated()) {
    http_response_code(401);
    echo json_encode(['error' => 'Authentication required']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {
    case 'GET':
        $sql = $id ? "SELECT * FROM contact_submissions WHERE id = ?" : "SELECT * FROM contact_submissions ORDER BY submitted_at DESC, id DESC";
        $stmt = pdoExecute($pdo, $sql, $id ? [$id] : []);
        $result = $stmt ? ($id ? $stmt->fetch() : $stmt->fetchAll()) : [];
        echo json_encode(['success' => true, 'status' => 'success', 'data' => $result]);
        break;

    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(['error' => 'Message ID required.']); exit; }
        $ok = pdoExecute($pdo, "DELETE FROM contact_submissions WHERE id = ?", [$id]);
        http_response_code($ok ? 200 : 500);
        echo json_encode(['success' => (bool)$ok, 'status' => $ok ? 'success' : 'error']);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
}
