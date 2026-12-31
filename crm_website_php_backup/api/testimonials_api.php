<?php
// public_html/api/testimonials_api.php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';

$is_admin_request = isAuthenticated();
// Note: PUBLIC POST is allowed (submission), but PUT/DELETE require auth.
if (!$is_admin_request && in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'DELETE'])) {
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
        // ADMIN READ: Fetch all (approved and unapproved)
        $sql = "SELECT t.*, m.name AS member_name 
                FROM testimonials t 
                LEFT JOIN master m ON t.association_id = m.association_id";
        $params = [];
        $where = [];

        if (!$is_admin_request) { // Public view only gets approved (is_approved logic restored)
             $where[] = "t.is_approved = 1";
        }
        if ($id) { $where[] = "t.testimonial_id = ?"; $params[] = $id; }
        
        if (!empty($where)) { $sql .= " WHERE " . implode(' AND ', $where); }
        $sql .= " ORDER BY t.submitted_at DESC";
        
        $stmt = pdoExecute($pdo, $sql, $params);
        $result = $stmt ? ($id ? $stmt->fetch() : $stmt->fetchAll()) : [];

        // Prepend BASE_URL to file paths
        if ($result && (!$is_admin_request || $id)) {
            $is_single = $id && $result;
            $items = $is_single ? [$result] : $result;

            foreach ($items as &$item) {
                if (isset($item['profile_img_url']) && $item['profile_img_url']) $item['profile_img_url'] = BASE_URL . $item['profile_img_url'];
                if (isset($item['company_logo']) && $item['company_logo']) $item['company_logo'] = BASE_URL . $item['company_logo'];
            }
            if ($is_single) { $result = $items[0]; } else { $result = $items; }
        }
        
        http_response_code(200);
        echo json_encode(['status' => 'success', 'data' => $result]);
        break;

    case 'POST': // Submission (Public or Admin)
        if (empty($input['person_name']) || empty($input['text'])) { http_response_code(400); echo json_encode(['error' => 'Name and text are required.']); exit; }

        // is_approved logic restored
        $sql = "INSERT INTO testimonials (association_id, person_name, job_role, company_logo, text, profile_img_url, is_approved) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $params = [
            $input['association_id'] ?? null, $input['person_name'], $input['job_role'] ?? null, 
            $input['company_logo'] ?? null, $input['text'], $input['profile_img_url'] ?? null, $is_admin_request ? 1 : 0 // Auto-approve if admin posts
        ];
        
        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(201);
            $message = $is_admin_request ? 'Testimonial submitted successfully.' : 'Testimonial submitted and pending approval.';
            echo json_encode(['status' => 'success', 'message' => $message]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create testimonial.']);
        }
        break;

    case 'PUT':
        if (!$id || empty($input['person_name'])) { http_response_code(400); echo json_encode(['error' => 'ID and name required for update.']); exit; }

        // is_approved logic restored
        $sql = "UPDATE testimonials SET association_id=?, person_name=?, job_role=?, company_logo=?, text=?, profile_img_url=?, is_approved=? WHERE testimonial_id=?";
        $params = [
            $input['association_id'] ?? null, $input['person_name'], $input['job_role'] ?? null, 
            $input['company_logo'] ?? null, $input['text'], $input['profile_img_url'] ?? null, $input['is_approved'] ?? 0, $id
        ];

        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Testimonial updated successfully.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update testimonial.']);
        }
        break;

    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(['error' => 'Testimonial ID required for delete.']); exit; }
        
        $sql = "DELETE FROM testimonials WHERE testimonial_id = ?";
        if (pdoExecute($pdo, $sql, [$id])) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Testimonial deleted successfully.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete testimonial.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}
?>