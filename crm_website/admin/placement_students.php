<?php
// public_html/admin/placement_students.php
// DB Table: placements
// Columns: placement_id (PK, AI), asso_id (FK), company_name, role, location, academic_year, is_featured
require_once 'layout/header.php';

$page_title = 'Placement Records';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$placement  = [];

// Pre-load master members for selection
try {
    $master_members = $pdo->query("SELECT asso_id, name, batch FROM master WHERE user_type != 'Faculty' ORDER BY name ASC")->fetchAll();
} catch (PDOException $e) { $master_members = []; }

// ── Handle POST ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_placement']) || isset($_POST['edit_placement']))) {
    $is_edit     = isset($_POST['edit_placement']);
    $original_id = $_POST['original_id'] ?? null;

    $asso_id       = trim($_POST['asso_id']);   // VARCHAR e.g. ASTRA_23_1005
    $company_name  = trim($_POST['company_name']);
    $role          = trim($_POST['role']);
    $location      = trim($_POST['location']);
    $academic_year = trim($_POST['academic_year']);
    $is_featured   = isset($_POST['is_featured']) ? 1 : 0;

    try {
        if ($is_edit && $original_id) {
            $sql    = "UPDATE placements SET asso_id=?, company_name=?, role=?, location=?, academic_year=?, is_featured=? WHERE placement_id=?";
            $params = [$asso_id, $company_name, $role, $location, $academic_year, $is_featured, $original_id];
        } else {
            $sql    = "INSERT INTO placements (asso_id, company_name, role, location, academic_year, is_featured) VALUES (?,?,?,?,?,?)";
            $params = [$asso_id, $company_name, $role, $location, $academic_year, $is_featured];
        }

        if (pdoExecute($pdo, $sql, $params)) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Placement record saved!</div>";
            $action  = 'view';
        } else { throw new Exception("Database operation failed."); }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
        $action  = $is_edit ? 'edit' : 'add';
        $placement = $_POST;
    }
}

// ── Handle DELETE ───────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    try {
        if (pdoExecute($pdo, "DELETE FROM placements WHERE placement_id = ?", [$record_id])) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Record deleted.</div>";
        }
    } catch (Exception $e) { $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>"; }
    $action = 'view';
}

// ── Quick Toggle Feature ──────────────────────────────────────
if ($action === 'toggle' && $record_id) {
    try {
        pdoExecute($pdo, "UPDATE placements SET is_featured = 1 - is_featured WHERE placement_id = ?", [$record_id]);
    } catch (Exception $e) { }
    $action = 'view';
}

// ── Load Edit ───────────────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt = pdoExecute($pdo, "SELECT * FROM placements WHERE placement_id = ?", [$record_id]);
    $placement = $stmt ? $stmt->fetch() : null;
    if (!$placement) $action = 'view';
}

// ── Load All ────────────────────────────────────────────────────
if ($action === 'view') {
    $sql = "SELECT p.*, m.name as member_name, m.batch, m.img_url
            FROM placements p
            INNER JOIN master m ON p.asso_id = m.asso_id
            ORDER BY p.academic_year DESC";
    $placements = $pdo->query($sql)->fetchAll();
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-amber"><i class="fas fa-graduation-cap"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Track and showcase student career placements</p>
    </div>
    <?php if ($action === 'view'): ?>
    <a href="?action=add" class="btn-aurora" id="add-placement-btn"><i class="fas fa-plus"></i> New Placement</a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-list" style="color:var(--accent-5)"></i> Placement History (<?= count($placements ?? []) ?>)</h5>
        <div class="search-bar"><i class="fas fa-search"></i><input type="text" id="table-search" placeholder="Search placements…"></div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="placements-table">
            <thead><tr><th>Student</th><th>Company / Role</th><th>Academic Year</th><th>Featured</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($placements ?? [] as $p): ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:.6rem">
                            <?php if (!empty($p['img_url'])): ?>
                                <img src="<?= BASE_URL . htmlspecialchars($p['img_url']) ?>" class="table-avatar" alt="Photo">
                            <?php else: ?>
                                <div class="table-avatar-placeholder"><?= strtoupper(substr($p['member_name'], 0, 1)) ?></div>
                            <?php endif; ?>
                            <div>
                                <div class="cell-primary"><?= htmlspecialchars($p['member_name']) ?></div>
                                <div class="cell-muted">Batch: <?= htmlspecialchars($p['batch']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="cell-primary"><?= htmlspecialchars($p['company_name']) ?></div>
                        <div class="cell-muted"><?= htmlspecialchars($p['role']) ?> · <?= htmlspecialchars($p['location'] ?? 'N/A') ?></div>
                    </td>
                    <td><span class="badge-glass badge-info"><?= htmlspecialchars($p['academic_year']) ?></span></td>
                    <td>
                        <a href="?action=toggle&id=<?= $p['placement_id'] ?>" style="text-decoration:none">
                            <span class="badge-glass <?= $p['is_featured'] ? 'badge-active' : 'badge-neutral' ?>">
                                <?= $p['is_featured'] ? '<i class="fas fa-star me-1"></i> Featured' : 'Normal' ?>
                            </span>
                        </a>
                    </td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= $p['placement_id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= $p['placement_id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($placements)): ?><tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--text-muted)">No placements recorded yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-<?= $action === 'add' ? 'plus-circle' : 'pen-to-square' ?>" style="color:var(--accent-5)"></i>
            <?= $action === 'add' ? 'Add Placement Record' : 'Edit Placement' ?>
        </h5>
        <a href="placement_students.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <form action="placement_students.php" method="POST" id="placement-form">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="original_id" value="<?= $placement['placement_id'] ?>">
                <input type="hidden" name="edit_placement" value="1">
            <?php else: ?>
                <input type="hidden" name="add_placement" value="1">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Select Student (from Master) <span style="color:var(--accent-6)">*</span></label>
                    <select name="asso_id" class="form-select" required>
                        <option value="">— Select Member —</option>
                        <?php foreach($master_members as $m): ?>
                            <option value="<?= $m['asso_id'] ?>" <?= (($placement['asso_id'] ?? '') == $m['asso_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['name']) ?> (Batch: <?= htmlspecialchars($m['batch']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Company Name <span style="color:var(--accent-6)">*</span></label>
                    <input type="text" class="form-control" name="company_name" value="<?= htmlspecialchars($placement['company_name'] ?? '') ?>" required placeholder="e.g. Google India">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Job Role / Title</label>
                    <input type="text" class="form-control" name="role" value="<?= htmlspecialchars($placement['role'] ?? '') ?>" placeholder="e.g. Software Engineer">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Work Location</label>
                    <input type="text" class="form-control" name="location" value="<?= htmlspecialchars($placement['location'] ?? '') ?>" placeholder="e.g. Bangalore, KA">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Academic Year</label>
                    <select name="academic_year" class="form-select" required>
                        <?php 
                        $current_selected_year = htmlspecialchars($placement['academic_year'] ?? '');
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
                    </select>" required>
                </div>
                <div class="col-md-2 d-flex align-items-center">
                    <div class="form-check form-switch" style="margin-top:1.8rem">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="is-featured" value="1" <?= !empty($placement['is_featured']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is-featured">Featured?</label>
                    </div>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="placement_students.php" class="btn-glass"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" id="placement-submit-btn" class="<?= $action === 'add' ? 'btn-success-glow' : 'btn-aurora' ?>">
                    <i class="fas fa-save"></i> <?= $action === 'add' ? 'Save Record' : 'Update Record' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'layout/footer.php'; ?>