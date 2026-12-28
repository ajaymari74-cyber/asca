<?php
// questionbank/fetch_questions.php — Secured (PDO prepared statements) + Separate Question Bank DB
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

$pdo = null;
foreach ($qb_hosts as $h) {
    try {
        $pdo = new PDO(
            "mysql:host={$h};port={$db_port};dbname={$db_name};charset=utf8mb4",
            $db_user,
            $db_pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_TIMEOUT => 5]
        );
        break;
    } catch (PDOException $e) {
        $pdo = null;
    }
}
if (!$pdo) {
    http_response_code(500);
    die('<div class="alert alert-danger">Question Bank database connection failed.</div>');
}

// Handle JSON or AJAX POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['graduation'])) {
    $graduation = trim($_POST['graduation']);
    $course     = trim($_POST['course'] ?? '');
    $semester   = trim($_POST['semester'] ?? '');
    $year       = (int)($_POST['year'] ?? 0);

    preg_match('/(\d+)/', $semester, $m);
    $semPattern = isset($m[1]) ? '%' . $m[1] . '%' : $semester;

    $stmt = $pdo->prepare(
        "SELECT paper_type, subject_code, subject_name, file_link, semester, year
         FROM question_papers
         WHERE graduation = ?
           AND course = ?
           AND (LOWER(semester) = LOWER(?) OR semester LIKE ?)
           AND year = ?
         ORDER BY subject_code ASC"
    );
    $stmt->execute([$graduation, $course, $semester, $semPattern, $year]);
    $rows = $stmt->fetchAll();

    if (isset($_POST['format']) && $_POST['format'] === 'json') {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => true, 'data' => $rows]);
        exit;
    }

    if (count($rows) > 0) {
        echo '<div class="table-responsive mt-4 shadow-sm rounded-3 overflow-hidden">';
        echo '<table class="table table-hover align-middle mb-0 bg-white">';
        echo '<thead class="table-primary"><tr><th>Paper Type</th><th>Code</th><th>Subject Name</th><th class="text-center">Action</th></tr></thead><tbody>';
        foreach ($rows as $row) {
            echo '<tr>';
            echo '<td><span class="badge bg-secondary">' . htmlspecialchars($row['paper_type']) . '</span></td>';
            echo '<td><strong>' . htmlspecialchars($row['subject_code']) . '</strong></td>';
            echo '<td>' . htmlspecialchars($row['subject_name']) . '</td>';
            echo '<td class="text-center"><a href="' . htmlspecialchars($row['file_link']) . '" class="btn btn-primary btn-sm rounded-pill px-3" target="_blank" rel="noopener noreferrer"><i class="fas fa-download"></i> Download</a></td>';
            echo '</tr>';
        }
        echo '</tbody></table></div>';
    } else {
        echo '<div class="alert alert-warning text-center mt-4 rounded-pill shadow-sm"><i class="fas fa-search"></i> No papers found for this specific combination.</div>';
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Question Bank | ASCA Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: radial-gradient(circle at top left, #eef2ff, #f8fafc); font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif; min-height: 100vh; }
        .search-card { border-radius: 24px; border: 1px solid #e2e8f0; box-shadow: 0 20px 50px rgba(15,23,42,.08); background: #fff; padding: 32px; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary"><i class="fas fa-book-open me-2"></i>Digital Question Bank</h2>
                <p class="text-muted">Select your criteria below to fetch past examination papers</p>
            </div>
            <div class="search-card">
                <form id="searchForm" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold small">Graduation</label>
                        <select name="graduation" id="gradSelect" class="form-select bg-light border-0" required onchange="populateCourses()">
                            <option value="" disabled selected>Choose</option>
                            <option value="UG">Undergraduate (UG)</option>
                            <option value="PG">Postgraduate (PG)</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-bold small">Department</label>
                        <select name="course" id="courseSelect" class="form-select bg-light border-0" required>
                            <option value="" disabled selected>Select Graduation First</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold small">Semester</label>
                        <select name="semester" id="semSelect" class="form-select bg-light border-0" required>
                            <option value="Semester 1">Sem I</option>
                            <option value="Semester 2">Sem II</option>
                            <option value="Semester 3">Sem III</option>
                            <option value="Semester 4">Sem IV</option>
                            <option value="Semester 5">Sem V</option>
                            <option value="Semester 6">Sem VI</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold small">Year</label>
                        <select name="year" class="form-select bg-light border-0" required>
                            <?php for ($y = 2020; $y <= 2030; $y++): ?>
                                <option value="<?= $y ?>" <?= $y === 2026 ? 'selected' : '' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-12 mt-4 text-center">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow"><i class="fas fa-search me-2"></i>Search Papers</button>
                    </div>
                </form>
            </div>
            <div id="resultsArea"></div>
        </div>
    </div>
</div>
<script>
const courseData = {
    "UG": ["B.A. Tamil", "B.A. English", "B.B.A. Business Administration", "B.Com. (Commerce)", "B.Sc. Mathematics", "B.Sc. Physics", "B.Sc. Chemistry", "B.C.A. Bachelor of Computer Application"],
    "PG": ["M.A English", "M.Sc Maths", "M.Sc Commerce", "M.Com"]
};
function populateCourses() {
    const grad = document.getElementById('gradSelect').value;
    const sel = document.getElementById('courseSelect');
    sel.innerHTML = '<option value="" disabled selected>Select Department</option>';
    (courseData[grad] || []).forEach(c => {
        const opt = document.createElement('option');
        opt.value = c; opt.textContent = c;
        sel.appendChild(opt);
    });
}
document.getElementById('searchForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    document.getElementById('resultsArea').innerHTML = '<div class="text-center mt-5"><div class="spinner-border text-primary"></div><p class="mt-2 text-muted">Fetching papers...</p></div>';
    fetch('fetch_questions.php', { method: 'POST', body: formData })
      .then(r => r.text())
      .then(html => { document.getElementById('resultsArea').innerHTML = html; });
});
</script>
</body>
</html>
