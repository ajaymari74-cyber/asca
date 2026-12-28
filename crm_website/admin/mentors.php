<?php
// public_html/admin/mentors.php
// DB Table: association_mentors
// Columns: mentor_id (PK, AI), asso_id (FK → master), position_title, display_order, academic_year
require_once 'layout/header.php';

try {
    $pdo->exec("ALTER TABLE association_mentors ADD COLUMN academic_year VARCHAR(20) DEFAULT ''");
} catch (Exception $e) {}

$page_title = 'Association Mentors';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$mentor     = [];

// Pre-load master members for the dropdown
try {
    $master_members = $pdo->query("SELECT asso_id, name, batch, user_type FROM master ORDER BY name ASC")->fetchAll();
} catch (PDOException $e) {
    $master_members = [];
}

// ── Handle POST (Add / Edit) ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_mentor']) || isset($_POST['edit_mentor']))) {
    $is_edit        = isset($_POST['edit_mentor']);
    $original_id    = $_POST['original_id'] ?? null;

    $asso_id        = !empty($_POST['asso_id']) ? trim($_POST['asso_id']) : null;  // VARCHAR e.g. ASTRA_23_1005
    $position_title = trim($_POST['position_title']);
    $display_order  = (int)($_POST['display_order'] ?? 0);
    $academic_year  = trim($_POST['academic_year']);

    try {
        if ($is_edit && $original_id) {
            $sql    = "UPDATE association_mentors SET asso_id=?, position_title=?, display_order=?, academic_year=? WHERE mentor_id=?";
            $params = [$asso_id, $position_title, $display_order, $academic_year, $original_id];
        } else {
            $sql    = "INSERT INTO association_mentors (asso_id, position_title, display_order, academic_year) VALUES (?, ?, ?, ?)";
            $params = [$asso_id, $position_title, $display_order, $academic_year];
        }

        if (pdoExecute($pdo, $sql, $params)) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Mentor record saved!</div>";
            $action  = 'view';
        } else {
            throw new Exception("Database operation failed.");
        }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'><i class='fas fa-exclamation-circle'></i> Error: " . htmlspecialchars($e->getMessage()) . "</div>";
        $action  = $is_edit ? 'edit' : 'add';
        $mentor  = $_POST;
    }
}

// ── Handle DELETE ──────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    try {
        if (pdoExecute($pdo, "DELETE FROM association_mentors WHERE mentor_id = ?", [$record_id])) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Mentor record deleted.</div>";
        }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'><i class='fas fa-exclamation-circle'></i> " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    $action = 'view';
}

// ── Load Edit Record ───────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt   = pdoExecute($pdo, "SELECT * FROM association_mentors WHERE mentor_id = ?", [$record_id]);
    $mentor = $stmt ? $stmt->fetch() : null;
    if (!$mentor) $action = 'view';
}

// ── Load All Records ───────────────────────────────────────────
if ($action === 'view') {
    $mentors = $pdo->query(
        "SELECT am.*, m.name AS member_name, m.batch, m.user_type, m.img_url AS member_img
         FROM association_mentors am
         LEFT JOIN master m ON am.asso_id = m.asso_id
         ORDER BY am.display_order ASC, am.academic_year DESC"
    )->fetchAll();
}
?>

<!-- Page Header -->
<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-cyan"><i class="fas fa-chalkboard-user"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Assign association mentor roles to master members</p>
    </div>
    <?php if ($action === 'view'): ?>
    <a href="?action=add" class="btn-aurora" id="add-mentor-btn"><i class="fas fa-plus"></i> Add Mentor Role</a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-list" style="color:var(--accent-3)"></i> All Mentor Assignments (<?= count($mentors ?? []) ?>)</h5>
        <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" id="table-search" placeholder="Search mentors…">
        </div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="mentors-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Member</th>
                    <th>Position Title</th>
                    <th>Academic Year</th>
                    <th>Display Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mentors ?? [] as $m): ?>
                <tr>
                    <td>
                        <?php if (!empty($m['member_img'])): ?>
                            <img src="<?= BASE_URL . htmlspecialchars($m['member_img']) ?>" alt="Photo" class="table-avatar">
                        <?php else: ?>
                            <div class="table-avatar-placeholder"><?= strtoupper(substr($m['member_name'] ?? 'M', 0, 1)) ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="cell-primary"><?= htmlspecialchars($m['member_name'] ?? 'Unknown') ?></div>
                        <div class="cell-muted">Batch: <?= htmlspecialchars($m['batch'] ?? '—') ?></div>
                    </td>
                    <td><span class="cell-primary"><?= htmlspecialchars($m['position_title'] ?? '—') ?></span></td>
                    <td><span class="badge-glass badge-info"><?= htmlspecialchars($m['academic_year'] ?? '—') ?></span></td>
                    <td><span class="badge-glass badge-neutral"><?= $m['display_order'] ?></span></td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= $m['mentor_id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= $m['mentor_id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($mentors)): ?>
                <tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--text-muted)">No mentor assignments yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title">
            <i class="fas <?= $action === 'add' ? 'fa-plus-circle' : 'fa-pen-to-square' ?>" style="color:var(--accent-3)"></i>
            <?= $action === 'add' ? 'Assign New Mentor Role' : 'Edit Mentor Assignment' ?>
        </h5>
        <a href="mentors.php" class="btn-glass" id="back-mentors-btn"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <form action="mentors.php" method="POST" id="mentor-form">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="original_id" value="<?= htmlspecialchars($mentor['mentor_id']) ?>">
                <input type="hidden" name="edit_mentor" value="1">
            <?php else: ?>
                <input type="hidden" name="add_mentor" value="1">
            <?php endif; ?>

            <div class="form-section-title">Select Member</div>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Master Member <span style="color:var(--accent-6)">*</span></label>
                    <select name="asso_id" id="mentor-asso-select" class="form-select" required>
                        <option value="">— Choose a member —</option>
                        <?php foreach ($master_members as $mem): ?>
                            <option value="<?= $mem['asso_id'] ?>"
                                <?= (($mentor['asso_id'] ?? '') == $mem['asso_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($mem['name']) ?> (<?= htmlspecialchars($mem['user_type']) ?> · Batch <?= htmlspecialchars($mem['batch'] ?? '—') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Academic Year</label>
                    <select name="academic_year" class="form-select" required>
                        <?php 
                        $current_selected_year = htmlspecialchars($mentor['academic_year'] ?? '');
                        if (empty($current_selected_year)) {
                            $current_selected_year = date('Y') . '-' . (date('Y')+1);
                        }
                        for ($year = 2020; $year <= 2029; $year++) {
                            $next_year = $year + 1;
                            $academic_year_value = "$year-$next_year";
                            $selected = ($current_selected_year == $academic_year_value) ? 'selected' : '';
                            echo "<option value=\"$academic_year_value\" $selected>$academic_year_value</option>";
                        }
                        ?>
                    </select>" placeholder="e.g. 2025-2026">
                </div>
            </div>

            <div class="form-section-title">Role Details</div>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Position Title</label>
                    <input type="text" class="form-control" name="position_title" id="mentor-position" value="<?= htmlspecialchars($mentor['position_title'] ?? '') ?>" placeholder="e.g. Faculty Mentor, HOD Representative">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Display Order</label>
                    <input type="number" class="form-control" name="display_order" id="mentor-order" value="<?= htmlspecialchars($mentor['display_order'] ?? 0) ?>" min="0">
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="mentors.php" class="btn-glass"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" id="mentor-submit-btn" class="btn-aurora">
                    <i class="fas fa-save"></i>
                    <?= $action === 'add' ? 'Assign Mentor' : 'Update Assignment' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'layout/footer.php'; ?>