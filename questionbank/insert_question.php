<?php
// questionbank/insert_question.php — Secured with PDO prepared statements + Separate Question Bank DB
header('Content-Type: application/json; charset=UTF-8');

$qb_hosts = array_values(array_unique(array_filter([
    getenv('QB_DB_HOST') ?: null,
    'localhost',
    '127.0.0.1',
    'srv1002.hstgr.io',
])));
$db_port = getenv('QB_DB_PORT') ?: '3306';
$db_name = getenv('QB_DB_NAME') ?: 'u671259361_question_bank';
$db_user = getenv('QB_DB_USER') ?: 'u671259361_root1';
$db_pass = getenv('QB_DB_PASS') ?: 'Quest1007';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'POST method required']);
    exit;
}

try {
    $pdo = null;
    foreach ($qb_hosts as $h) {
        try {
            $pdo = new PDO(
                "mysql:host={$h};port={$db_port};dbname={$db_name};charset=utf8mb4",
                $db_user,
                $db_pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]
            );
            break;
        } catch (PDOException $e) {
            $pdo = null;
        }
    }
    if (!$pdo) {
        throw new PDOException('Could not connect to Question Bank database.');
    }

    $graduation   = trim($_POST['graduation'] ?? 'UG');
    $course       = trim($_POST['course'] ?? '');
    $semester     = trim($_POST['semester'] ?? '');
    $year         = (int)($_POST['year'] ?? 0);
    $subject_code = strtoupper(trim($_POST['subject_code'] ?? ''));
    $paper_type   = trim($_POST['paper_type'] ?? 'Core');
    $subject_name = trim($_POST['subject_name'] ?? '');
    $file_link    = trim($_POST['file_link'] ?? '');

    if (!$course || !$semester || !$year || !$subject_code || !$subject_name || !$file_link) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    // Normalize semester ("semester 1" -> "Semester 1")
    if (preg_match('/(\d+)/', $semester, $m)) {
        $semester = 'Semester ' . $m[1];
    }

    $dup = $pdo->prepare(
        "SELECT paper_id FROM question_papers
         WHERE graduation = ? AND course = ? AND semester = ? AND year = ? AND subject_code = ? LIMIT 1"
    );
    $dup->execute([$graduation, $course, $semester, $year, $subject_code]);

    if ($dup->fetchColumn()) {
        echo json_encode(['status' => 'duplicate', 'message' => 'Record already exists.']);
        exit;
    }

    $stmt = $pdo->prepare(
        "INSERT INTO question_papers (graduation, course, semester, year, subject_code, paper_type, subject_name, file_link)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $ok = $stmt->execute([$graduation, $course, $semester, $year, $subject_code, $paper_type, $subject_name, $file_link]);

    echo json_encode(['status' => $ok ? 'success' : 'failure']);
} catch (PDOException $e) {
    error_log('insert_question error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'failure', 'message' => 'Database error.']);
}
