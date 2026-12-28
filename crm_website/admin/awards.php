<?php
// public_html/admin/awards.php
// DB Table: awards
// Columns: award_id (PK,AI), title, achievement_date, academic_year, description, award_img_url
require_once 'layout/header.php';

$page_title = 'Awards & Recognition';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$award      = [];

$upload_dir_base  = dirname(__DIR__) . '/uploads/';
$upload_rel_base  = 'uploads/';

// ── Handle POST ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_award']) || isset($_POST['edit_award']))) {
    $is_edit     = isset($_POST['edit_award']);
    $original_id = $_POST['original_id'] ?? null;

    $title            = trim($_POST['title']);
    $achievement_date = !empty($_POST['achievement_date']) ? $_POST['achievement_date'] : null;
    $academic_year    = trim($_POST['academic_year']);
    $description      = trim($_POST['description']);
    $current_img      = $_POST['current_img_url'] ?? null;
    $award_img_url    = $current_img;

    $year_folder = empty($academic_year) ? date('Y') . '-' . (date('Y')+1) : $academic_year;
    $upload_dir  = dirname(__DIR__) . '/uploads/' . $year_folder . '/images/';
    $upload_rel  = 'uploads/' . $year_folder . '/images/';

    try {
        if (isset($_FILES['award_img_url']) && $_FILES['award_img_url']['error'] == UPLOAD_ERR_OK) {
            $new = uploadFile($_FILES['award_img_url'], $upload_dir, $upload_rel,
                              ['image/jpeg','image/png','image/webp'], 5 * 1024 * 1024);
            if ($new) {
                if ($is_edit && $current_img) deleteFile($current_img, dirname(__DIR__) . '/');
                $award_img_url = $new;
            } else { $message .= "<div class='alert alert-warning'>Image upload failed.</div>"; }
        }

        if ($is_edit && $original_id) {
            $sql    = "UPDATE awards SET title=?, achievement_date=?, academic_year=?, description=?, award_img_url=? WHERE award_id=?";
            $params = [$title, $achievement_date, $academic_year, $description, $award_img_url, $original_id];
        } else {
            $sql    = "INSERT INTO awards (title, achievement_date, academic_year, description, award_img_url) VALUES (?,?,?,?,?)";
            $params = [$title, $achievement_date, $academic_year, $description, $award_img_url];
        }

        if (pdoExecute($pdo, $sql, $params)) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Award saved!</div>";
            $action  = 'view';
        } else { throw new Exception("Database operation failed."); }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
        $action  = $is_edit ? 'edit' : 'add';
        $award   = $_POST;
    }
}

// ── Handle DELETE ───────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    try {
        $stmt = pdoExecute($pdo, "SELECT award_img_url FROM awards WHERE award_id = ?", [$record_id]);
        $old  = $stmt ? $stmt->fetchColumn() : null;
        if (pdoExecute($pdo, "DELETE FROM awards WHERE award_id = ?", [$record_id])) {
            if ($old) deleteFile($old, dirname(__DIR__) . '/');
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Award deleted.</div>";
        }
    } catch (Exception $e) { $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>"; }
    $action = 'view';
}

// ── Load Edit ───────────────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt  = pdoExecute($pdo, "SELECT * FROM awards WHERE award_id = ?", [$record_id]);
    $award = $stmt ? $stmt->fetch() : null;
    if (!$award) $action = 'view';
}

// ── Load All ────────────────────────────────────────────────────
if ($action === 'view') {
    $awards = $pdo->query("SELECT * FROM awards ORDER BY achievement_date DESC, award_id DESC")->fetchAll();
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-amber"><i class="fas fa-trophy"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Association awards and recognitions</p>
    </div>
    <?php if ($action === 'view'): ?>
    <a href="?action=add" class="btn-aurora" id="add-award-btn"><i class="fas fa-plus"></i> Add Award</a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-trophy" style="color:var(--accent-5)"></i> All Awards (<?= count($awards ?? []) ?>)</h5>
        <div class="search-bar"><i class="fas fa-search"></i><input type="text" id="table-search" placeholder="Search awards…"></div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="awards-table">
            <thead><tr><th>Image</th><th>Title</th><th>Date</th><th>Academic Year</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($awards ?? [] as $a): ?>
                <tr>
                    <td>
                        <?php if (!empty($a['award_img_url'])): ?>
                            <img src="<?= BASE_URL . htmlspecialchars($a['award_img_url']) ?>" class="table-avatar" alt="Award">
                        <?php else: ?>
                            <div class="table-avatar-placeholder" style="background:var(--gradient-amber)"><i class="fas fa-trophy" style="font-size:.75rem"></i></div>
                        <?php endif; ?>
                    </td>
                    <td><div class="cell-primary"><?= htmlspecialchars($a['title']) ?></div></td>
                    <td><?= $a['achievement_date'] ? date('M j, Y', strtotime($a['achievement_date'])) : '—' ?></td>
                    <td><span class="badge-glass badge-info"><?= htmlspecialchars($a['academic_year'] ?? '—') ?></span></td>
                    <td style="max-width:200px;font-size:.8rem;color:var(--text-muted)"><?= htmlspecialchars(substr($a['description'] ?? '', 0, 80)) ?><?= strlen($a['description'] ?? '') > 80 ? '…' : '' ?></td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= $a['award_id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= $a['award_id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($awards)): ?><tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--text-muted)">No awards yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-<?= $action === 'add' ? 'plus-circle' : 'pen-to-square' ?>" style="color:var(--accent-5)"></i>
            <?= $action === 'add' ? 'Add New Award' : 'Edit: ' . htmlspecialchars($award['title'] ?? '') ?>
        </h5>
        <a href="awards.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <form action="awards.php" method="POST" enctype="multipart/form-data" id="award-form">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="original_id" value="<?= $award['award_id'] ?>">
                <input type="hidden" name="edit_award" value="1">
                <input type="hidden" name="current_img_url" value="<?= htmlspecialchars($award['award_img_url'] ?? '') ?>">
            <?php else: ?>
                <input type="hidden" name="add_award" value="1">
            <?php endif; ?>

            <div class="form-section-title">Award Details</div>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Award Title <span style="color:var(--accent-6)">*</span></label>
                    <input type="text" class="form-control" name="title" id="award-title" value="<?= htmlspecialchars($award['title'] ?? '') ?>" required placeholder="e.g. Best Innovation Award">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Achievement Date</label>
                    <input type="date" class="form-control" name="achievement_date" id="award-date" value="<?= htmlspecialchars($award['achievement_date'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Academic Year</label>
                    <select name="academic_year" class="form-select" required>
                        <?php 
                        $current_selected_year = htmlspecialchars($award['academic_year'] ?? '');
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
                <div class="col-md-4">
                    <label class="form-label">Award Image</label>
                    <input type="file" class="form-control" name="award_img_url" id="award-img" accept="image/*">
                    <?php if ($action === 'edit' && !empty($award['award_img_url'])): ?>
                    <div class="img-preview-wrap"><img src="<?= BASE_URL . htmlspecialchars($award['award_img_url']) ?>" class="img-preview" alt="Current"><span class="img-preview-filename"><?= basename($award['award_img_url']) ?></span></div>
                    <?php endif; ?>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" id="award-desc" rows="4" placeholder="Describe the award, criteria, and achievement…"><?= htmlspecialchars($award['description'] ?? '') ?></textarea>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="awards.php" class="btn-glass"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" id="award-submit-btn" class="<?= $action === 'add' ? 'btn-success-glow' : 'btn-aurora' ?>">
                    <i class="fas fa-save"></i> <?= $action === 'add' ? 'Save Award' : 'Update Award' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'layout/footer.php'; ?>