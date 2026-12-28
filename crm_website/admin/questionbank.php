<?php
// admin/questionbank.php — Unified Question Bank Management (UG/PG + BCA highlighted for Mobile App)
require_once 'layout/header.php';

$page_title = 'Question Bank';
$action     = $_GET['action'] ?? 'view';
$paper_id   = isset($_GET['id']) ? (int)$_GET['id'] : null;
$message    = '';
$paper      = [];

$ug_courses = [
    'B.C.A. Bachelor of Computer Application',
    'B.A. English',
    'B.A. Tamil',
    'B.B.A. Business Administration',
    'B.Com. (Commerce)',
    'B.Sc. Mathematics',
    'B.Sc. Physics',
    'B.Sc. Chemistry',
];
$pg_courses = ['M.A English', 'M.Sc Maths', 'M.Sc Commerce', 'M.Com'];
$paper_types = ['Core', 'Allied', 'Elective', 'Major', 'Lab', 'Skill Based', 'Non-Major', 'Part I', 'Part II'];

// ── Handle ADD / EDIT ───────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_paper']) || isset($_POST['edit_paper']))) {
    $is_edit      = isset($_POST['edit_paper']);
    $id           = isset($_POST['paper_id']) ? (int)$_POST['paper_id'] : 0;
    $graduation   = ($_POST['graduation'] ?? 'UG') === 'PG' ? 'PG' : 'UG';
    $course       = trim($_POST['course'] ?? '');
    $semester     = trim($_POST['semester'] ?? 'Semester 1');
    $year         = (int)($_POST['year'] ?? date('Y'));
    $subject_code = strtoupper(trim($_POST['subject_code'] ?? ''));
    $paper_type   = trim($_POST['paper_type'] ?? 'Core');
    $subject_name = trim($_POST['subject_name'] ?? '');
    $file_link    = trim($_POST['file_link'] ?? '');
    $is_active    = isset($_POST['is_active']) ? 1 : 0;

    if (preg_match('/(\d+)/', $semester, $m)) $semester = 'Semester ' . $m[1];

    try {
        if ($is_edit && $id) {
            $sql = "UPDATE question_papers
                    SET graduation=?, course=?, semester=?, year=?, subject_code=?, paper_type=?, subject_name=?, file_link=?, is_active=?
                    WHERE paper_id=?";
            $ok = pdoExecute($pdo, $sql, [$graduation, $course, $semester, $year, $subject_code, $paper_type, $subject_name, $file_link, $is_active, $id]);
        } else {
            $dup = pdoExecute($pdo, "SELECT paper_id FROM question_papers WHERE graduation=? AND course=? AND semester=? AND year=? AND subject_code=? LIMIT 1",
                [$graduation, $course, $semester, $year, $subject_code]);
            if ($dup && $dup->fetchColumn()) {
                throw new Exception('A paper with this exact Graduation / Course / Semester / Year / Code already exists.');
            }
            $sql = "INSERT INTO question_papers (graduation, course, semester, year, subject_code, paper_type, subject_name, file_link, is_active)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $ok = pdoExecute($pdo, $sql, [$graduation, $course, $semester, $year, $subject_code, $paper_type, $subject_name, $file_link, $is_active]);
        }
        if ($ok) {
            invalidateCatalystCache(['qb:', 'home:']);
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Question paper saved & synced to mobile app!</div>";
            $action = 'view';
        } else {
            throw new Exception('Database error while saving question paper.');
        }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'><i class='fas fa-triangle-exclamation'></i> " . htmlspecialchars($e->getMessage()) . "</div>";
        $action = $is_edit ? 'edit' : 'add';
        $paper = $_POST;
    }
}

// ── Handle DELETE ───────────────────────────────────────────────
if ($action === 'delete' && $paper_id) {
    if (pdoExecute($pdo, "DELETE FROM question_papers WHERE paper_id = ?", [$paper_id])) {
        invalidateCatalystCache(['qb:', 'home:']);
        $message = "<div class='alert alert-success'><i class='fas fa-trash-alt'></i> Question paper deleted & synced.</div>";
    }
    $action = 'view';
}

// ── Load Record for EDIT ────────────────────────────────────────
if ($action === 'edit' && $paper_id) {
    $stmt = pdoExecute($pdo, "SELECT * FROM question_papers WHERE paper_id = ?", [$paper_id]);
    $paper = $stmt ? $stmt->fetch() : [];
    if (!$paper) $action = 'view';
}

// ── Load List + Filters ─────────────────────────────────────────
$filter_course = $_GET['course'] ?? '';
$filter_sem    = $_GET['semester'] ?? '';
$filter_year   = $_GET['year'] ?? '';
$papers = [];
$bca_count = 0;

if ($action === 'view') {
    try {
        $where = [];
        $params = [];
        if ($filter_course === 'BCA') {
            $where[] = "(UPPER(course) LIKE '%B.C.A%' OR UPPER(course) LIKE '%BCA%' OR UPPER(course) LIKE '%COMPUTER APPLICATION%')";
        } elseif ($filter_course !== '') {
            $where[] = "course = ?";
            $params[] = $filter_course;
        }
        if ($filter_sem !== '') { $where[] = "semester = ?"; $params[] = $filter_sem; }
        if ($filter_year !== '') { $where[] = "year = ?"; $params[] = (int)$filter_year; }
        $sql = "SELECT * FROM question_papers" . ($where ? " WHERE " . implode(' AND ', $where) : "") . " ORDER BY year DESC, semester ASC, subject_code ASC";
        $stmt = pdoExecute($pdo, $sql, $params);
        $papers = $stmt ? $stmt->fetchAll() : [];
        $bca_count = (int)$pdo->query("SELECT COUNT(*) FROM question_papers WHERE UPPER(graduation)='UG' AND (UPPER(course) LIKE '%B.C.A%' OR UPPER(course) LIKE '%BCA%')")->fetchColumn();
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Run the DB migration first to create <code>question_papers</code> table.</div>";
    }
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-cyan"><i class="fas fa-book-open"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Manage UG/PG exam papers — <strong><?= $bca_count ?> BCA papers</strong> are live in the Flutter Mobile App</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php if ($action === 'view'): ?>
            <a href="?course=BCA" class="btn-glass <?= $filter_course === 'BCA' ? 'border-info text-info' : '' ?>">
                <i class="fas fa-mobile-screen-button"></i> BCA Only (App)
            </a>
            <a href="?action=add&preset=bca" class="btn-aurora">
                <i class="fas fa-plus"></i> Add BCA Paper
            </a>
            <a href="?action=add" class="btn-glass">
                <i class="fas fa-file-circle-plus"></i> Add Other Course
            </a>
        <?php else: ?>
            <a href="questionbank.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back to List</a>
        <?php endif; ?>
    </div>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header flex-wrap gap-3">
        <h5 class="glass-card-title"><i class="fas fa-list" style="color:var(--accent-2)"></i> All Question Papers (<?= count($papers) ?>)</h5>
        <form method="GET" class="d-flex gap-2 flex-wrap align-items-center">
            <select name="course" class="form-select form-select-sm" style="width:auto;min-width:150px" onchange="this.form.submit()">
                <option value="">All Courses</option>
                <option value="BCA" <?= $filter_course === 'BCA' ? 'selected' : '' ?>>★ BCA (Mobile App)</option>
                <?php foreach (array_merge($ug_courses, $pg_courses) as $c): ?>
                    <option value="<?= htmlspecialchars($c) ?>" <?= $filter_course === $c ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="semester" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                <option value="">All Sem</option>
                <?php for ($s = 1; $s <= 6; $s++): ?>
                    <option value="Semester <?= $s ?>" <?= $filter_sem === "Semester $s" ? 'selected' : '' ?>>Sem <?= $s ?></option>
                <?php endfor; ?>
            </select>
            <select name="year" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                <option value="">All Years</option>
                <?php for ($y = 2027; $y >= 2020; $y--): ?>
                    <option value="<?= $y ?>" <?= $filter_year === (string)$y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
            <div class="search-bar"><i class="fas fa-search"></i><input type="text" id="table-search" placeholder="Search code or subject…"></div>
        </form>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Subject Name</th>
                    <th>Course</th>
                    <th>Sem / Year</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($papers as $p):
                    $isBca = stripos($p['course'], 'B.C.A') !== false || stripos($p['course'], 'BCA') !== false;
                ?>
                <tr>
                    <td><strong style="color:var(--accent-2);font-family:'Space Grotesk',monospace"><?= htmlspecialchars($p['subject_code']) ?></strong></td>
                    <td>
                        <div class="cell-primary"><?= htmlspecialchars($p['subject_name']) ?></div>
                        <?php if ($isBca): ?>
                            <span style="font-size:.68rem;color:#34d399;font-weight:600"><i class="fas fa-mobile-screen-button"></i> Synced to Mobile App</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge-glass <?= $isBca ? 'badge-active' : 'badge-info' ?>"><?= htmlspecialchars($p['graduation']) ?></span> <?= htmlspecialchars($p['course']) ?></td>
                    <td><?= htmlspecialchars($p['semester']) ?> · <strong><?= (int)$p['year'] ?></strong></td>
                    <td><span class="badge-glass badge-warning"><?= htmlspecialchars($p['paper_type']) ?></span></td>
                    <td><span class="badge-glass <?= $p['is_active'] ? 'badge-active' : 'badge-inactive' ?>"><?= $p['is_active'] ? 'Live' : 'Hidden' ?></span></td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="<?= htmlspecialchars($p['file_link']) ?>" target="_blank" rel="noopener" class="btn-icon btn-icon-view" title="Open PDF"><i class="fas fa-external-link-alt"></i></a>
                            <a href="?action=edit&id=<?= (int)$p['paper_id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= (int)$p['paper_id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($papers)): ?>
                    <tr><td colspan="7" style="text-align:center;padding:3rem;color:var(--text-muted)">
                        <i class="fas fa-book-open" style="font-size:2.4rem;opacity:.25;display:block;margin-bottom:.75rem"></i>
                        No question papers found. Click <strong>Add BCA Paper</strong> to publish your first paper!
                    </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php else:
    $is_bca_preset = ($_GET['preset'] ?? '') === 'bca';
    $cur_grad   = $paper['graduation'] ?? 'UG';
    $cur_course = $paper['course'] ?? ($is_bca_preset ? 'B.C.A. Bachelor of Computer Application' : '');
    $cur_sem    = $paper['semester'] ?? 'Semester 1';
    $cur_year   = (int)($paper['year'] ?? 2026);
    $cur_type   = $paper['paper_type'] ?? 'Core';
?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-file-circle-plus" style="color:var(--accent-1)"></i> <?= $action === 'edit' ? 'Edit Question Paper' : 'Add Question Paper' ?></h5>
    </div>
    <div class="glass-card-body">
        <form method="POST" action="questionbank.php">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="edit_paper" value="1">
                <input type="hidden" name="paper_id" value="<?= (int)$paper['paper_id'] ?>">
            <?php else: ?>
                <input type="hidden" name="add_paper" value="1">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Graduation</label>
                    <select name="graduation" id="qb-grad" class="form-select" required>
                        <option value="UG" <?= $cur_grad === 'UG' ? 'selected' : '' ?>>UG (Undergraduate)</option>
                        <option value="PG" <?= $cur_grad === 'PG' ? 'selected' : '' ?>>PG (Postgraduate)</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Course / Department</label>
                    <select name="course" id="qb-course" class="form-select" required>
                        <optgroup label="UG Courses">
                            <?php foreach ($ug_courses as $c): ?>
                                <option value="<?= htmlspecialchars($c) ?>" <?= $cur_course === $c ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="PG Courses">
                            <?php foreach ($pg_courses as $c): ?>
                                <option value="<?= htmlspecialchars($c) ?>" <?= $cur_course === $c ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Semester</label>
                    <select name="semester" class="form-select" required>
                        <?php for ($s = 1; $s <= 6; $s++): ?>
                            <option value="Semester <?= $s ?>" <?= $cur_sem === "Semester $s" ? 'selected' : '' ?>>Semester <?= $s ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Exam Year</label>
                    <select name="year" class="form-select" required>
                        <?php for ($y = 2027; $y >= 2020; $y--): ?>
                            <option value="<?= $y ?>" <?= $cur_year === $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Subject Code</label>
                    <input type="text" name="subject_code" class="form-control" placeholder="e.g., 23UCA31" value="<?= htmlspecialchars($paper['subject_code'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Paper Type</label>
                    <select name="paper_type" class="form-select" required>
                        <?php foreach ($paper_types as $t): ?>
                            <option value="<?= htmlspecialchars($t) ?>" <?= $cur_type === $t ? 'selected' : '' ?>><?= htmlspecialchars($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Subject Name</label>
                    <input type="text" name="subject_name" class="form-control" placeholder="e.g., Data Structures & Algorithms" value="<?= htmlspecialchars($paper['subject_name'] ?? '') ?>" required>
                </div>
                <div class="col-md-9">
                    <label class="form-label">PDF / File Link (Google Drive, Stratus, or Hostinger URL)</label>
                    <input type="url" name="file_link" class="form-control" placeholder="https://drive.google.com/file/d/..." value="<?= htmlspecialchars($paper['file_link'] ?? '') ?>" required>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" <?= (!isset($paper['is_active']) || $paper['is_active']) ? 'checked' : '' ?>>
                        <label class="form-check-label text-light" for="isActive">Visible / Active</label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="questionbank.php" class="btn-glass">Cancel</a>
                <button type="submit" class="btn-aurora"><i class="fas fa-cloud-arrow-up"></i> Save & Sync to App</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'layout/footer.php'; ?>
