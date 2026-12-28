<?php
// public_html/api/partners_api.php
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
        $sql = "SELECT partner_id, name, logo_url, website_url, type FROM partners";
        $params = [];
        if ($id) { $sql .= " WHERE partner_id = ?"; $params[] = $id; }
        $sql .= " ORDER BY type, name ASC";
        
        $stmt = pdoExecute($pdo, $sql, $params);
        $result = $stmt ? ($id ? $stmt->fetch() : $stmt->fetchAll()) : [];

        // Group partners by type for public view if not requesting a single ID
        if (!$id) {
            $partners_grouped = ['academic' => [], 'industry' => [], 'sponsor' => []];
            foreach ($result as $item) {
                if ($item['logo_url']) { $item['logo_url'] = BASE_URL . $item['logo_url']; }
                $partners_grouped[$item['type']][] = $item;
            }
            $result = $partners_grouped;
        } else {
             // Prepend BASE_URL for single item if requested
             if (isset($result['logo_url']) && $result['logo_url']) $result['logo_url'] = BASE_URL . $result['logo_url'];
        }

        http_response_code(200);
        echo json_encode(['status' => 'success', 'data' => $result]);
        break;

    case 'POST':
        if (empty($input['name'])) { http_response_code(400); echo json_encode(['error' => 'Partner name is required.']); exit; }

        $sql = "INSERT INTO partners (name, logo_url, website_url, type) VALUES (?, ?, ?, ?)";
        $params = [$input['name'], $input['logo_url'] ?? null, $input['website_url'] ?? null, $input['type'] ?? 'academic'];
        
        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Partner created.', 'id' => $pdo->lastInsertId()]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create partner.']);
        }
        break;

    case 'PUT':
        if (!$id || empty($input['name'])) { http_response_code(400); echo json_encode(['error' => 'ID and name required for update.']); exit; }

        $sql = "UPDATE partners SET name=?, logo_url=?, website_url=?, type=? WHERE partner_id=?";
        $params = [$input['name'], $input['logo_url'] ?? null, $input['website_url'] ?? null, $input['type'] ?? 'academic', $id];

        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Partner updated.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update partner.']);
        }
        break;

    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(['error' => 'Partner ID required for delete.']); exit; }
        
        $sql = "DELETE FROM partners WHERE partner_id = ?";
        if (pdoExecute($pdo, $sql, [$id])) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Partner deleted.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete partner.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}