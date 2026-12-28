<?php
// public_html/api/activities_api.php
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
        // ADMIN READ: Fetch all or one
        $sql = $id ? "SELECT * FROM activities WHERE activity_id = ?" : "SELECT * FROM activities ORDER BY year DESC, submitted_at DESC";
        $params = $id ? [$id] : [];
        $stmt = pdoExecute($pdo, $sql, $params);
        $result = $stmt ? ($id ? $stmt->fetch() : $stmt->fetchAll()) : [];
        http_response_code(200);
        echo json_encode(['status' => 'success', 'data' => $result]);
        break;

    case 'POST':
        if (empty($input['title'])) { http_response_code(400); echo json_encode(['error' => 'Title is required.']); exit; }

        $sql = "INSERT INTO activities (title, description, batch, year, image1, image2, image3, image4, image5, image6, image7, image8, image9, image10) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $params = [
            $input['title'], $input['description'] ?? null, $input['batch'] ?? null, $input['year'] ?? date('Y'),
            $input['image1'] ?? null, $input['image2'] ?? null, $input['image3'] ?? null, $input['image4'] ?? null,
            $input['image5'] ?? null, $input['image6'] ?? null, $input['image7'] ?? null, $input['image8'] ?? null,
            $input['image9'] ?? null, $input['image10'] ?? null
        ];
        
        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Activity created.', 'id' => $pdo->lastInsertId()]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to create activity.']);
        }
        break;

    case 'PUT':
        if (!$id || empty($input['title'])) { http_response_code(400); echo json_encode(['error' => 'ID and title required for update.']); exit; }

        $sql = "UPDATE activities SET title=?, description=?, batch=?, year=?, image1=?, image2=?, image3=?, image4=?, image5=?, image6=?, image7=?, image8=?, image9=?, image10=? WHERE activity_id=?";
        $params = [
            $input['title'], $input['description'] ?? null, $input['batch'] ?? null, $input['year'] ?? date('Y'),
            $input['image1'] ?? null, $input['image2'] ?? null, $input['image3'] ?? null, $input['image4'] ?? null,
            $input['image5'] ?? null, $input['image6'] ?? null, $input['image7'] ?? null, $input['image8'] ?? null,
            $input['image9'] ?? null, $input['image10'] ?? null, $id
        ];

        if (pdoExecute($pdo, $sql, $params)) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Activity updated successfully.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to update activity.']);
        }
        break;

    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(['error' => 'Activity ID required for delete.']); exit; }
        
        $sql = "DELETE FROM activities WHERE activity_id = ?";
        if (pdoExecute($pdo, $sql, [$id])) {
            http_response_code(200);
            echo json_encode(['status' => 'success', 'message' => 'Activity deleted successfully.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete activity.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported']);
        break;
}