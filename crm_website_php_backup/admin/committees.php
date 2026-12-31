<?php
// public_html/admin/committees.php
// DB Table: committees
// Columns: committee_id (PK, AI), committee_name, icon_url
require_once 'layout/header.php';

$page_title = 'Committees Management';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$committee   = [];

// Upload paths defined dynamically below
// $upload_dir = dirname(__DIR__) . '/uploads/committees/';
// $upload_rel = 'uploads/committees/';

// ── Handle POST ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_committee']) || isset($_POST['edit_committee']))) {
    $is_edit     = isset($_POST['edit_committee']);
    $original_id = $_POST['original_id'] ?? null;

    $committee_name = trim($_POST['committee_name']);
    $current_icon   = $_POST['current_icon_url'] ?? null;
    $icon_url       = $current_icon;
    
    $academic_year_post = trim($_POST['academic_year'] ?? '');
    $year_folder = empty($academic_year_post) ? date('Y') . '-' . (date('Y')+1) : $academic_year_post;
    $upload_dir = dirname(__DIR__) . '/uploads/' . $year_folder . '/committees/';
    $upload_rel = 'uploads/' . $year_folder . '/committees/';

    try {
        if (isset($_FILES['icon_url']) && $_FILES['icon_url']['error'] == UPLOAD_ERR_OK) {
            $new = uploadFile($_FILES['icon_url'], $upload_dir, $upload_rel,
                              ['image/jpeg','image/png','image/webp', 'image/svg+xml'], 2 * 1024 * 1024);
            if ($new) {
                if ($is_edit && $current_icon) deleteFile($current_icon, dirname(__DIR__) . '/');
                $icon_url = $new;
            } else { $message .= "<div class='alert alert-warning'>Icon upload failed.</div>"; }
        }

        if ($is_edit && $original_id) {
            $sql    = "UPDATE committees SET committee_name=?, icon_url=? WHERE committee_id=?";
            $params = [$committee_name, $icon_url, $original_id];
        } else {
            $sql    = "INSERT INTO committees (committee_name, icon_url) VALUES (?, ?)";
            $params = [$committee_name, $icon_url];
        }

        if (pdoExecute($pdo, $sql, $params)) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Committee saved!</div>";
            $action  = 'view';
        } else { throw new Exception("Database operation failed. Possible duplicate name."); }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
        $action  = $is_edit ? 'edit' : 'add';
        $committee = $_POST;
    }
}

// ── Handle DELETE ───────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    try {
        $stmt = pdoExecute($pdo, "SELECT icon_url FROM committees WHERE committee_id = ?", [$record_id]);
        $old  = $stmt ? $stmt->fetchColumn() : null;
        if (pdoExecute($pdo, "DELETE FROM committees WHERE committee_id = ?", [$record_id])) {
            if ($old) deleteFile($old, dirname(__DIR__) . '/');
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Committee deleted.</div>";
        }
    } catch (Exception $e) { $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>"; }
    $action = 'view';
}

// ── Load Edit ───────────────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt  = pdoExecute($pdo, "SELECT * FROM committees WHERE committee_id = ?", [$record_id]);
    $committee = $stmt ? $stmt->fetch() : null;
    if (!$committee) $action = 'view';
}

// ── Load All ────────────────────────────────────────────────────
if ($action === 'view') {
    $committees = $pdo->query("SELECT * FROM committees ORDER BY committee_name ASC")->fetchAll();
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-cyan"><i class="fas fa-sitemap"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Manage organization committees and groups</p>
    </div>
    <?php if ($action === 'view'): ?>
    <a href="?action=add" class="btn-aurora" id="add-committee-btn"><i class="fas fa-plus"></i> Add Committee</a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-list" style="color:var(--accent-3)"></i> All Committees (<?= count($committees ?? []) ?>)</h5>
        <div class="search-bar"><i class="fas fa-search"></i><input type="text" id="table-search" placeholder="Search committees…"></div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="committees-table">
            <thead><tr><th>Icon</th><th>Committee Name</th><th>Members</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($committees ?? [] as $c): ?>
                <tr>
                    <td>
                        <?php if (!empty($c['icon_url'])): ?>
                            <img src="<?= BASE_URL . htmlspecialchars($c['icon_url']) ?>" class="table-avatar" style="border-radius:8px" alt="Icon">
                        <?php else: ?>
                            <div class="table-avatar-placeholder" style="border-radius:8px"><i class="fas fa-users" style="font-size:.75rem"></i></div>
                        <?php endif; ?>
                    </td>
                    <td><div class="cell-primary"><?= htmlspecialchars($c['committee_name']) ?></div><div class="cell-muted">ID: #<?= $c['committee_id'] ?></div></td>
                    <td>
                        <a href="committee_members.php?cid=<?= $c['committee_id'] ?>" class="badge-glass badge-info" style="text-decoration:none">
                            <i class="fas fa-user-friends me-1"></i> View Members
                        </a>
                    </td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= $c['committee_id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= $c['committee_id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($committees)): ?><tr><td colspan="4" style="text-align:center;padding:2rem;color:var(--text-muted)">No committees found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-<?= $action === 'add' ? 'plus-circle' : 'pen-to-square' ?>" style="color:var(--accent-3)"></i>
            <?= $action === 'add' ? 'Add New Committee' : 'Edit Committee' ?>
        </h5>
        <a href="committees.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <form action="committees.php" method="POST" enctype="multipart/form-data" id="committee-form">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="original_id" value="<?= $committee['committee_id'] ?>">
                <input type="hidden" name="edit_committee" value="1">
                <input type="hidden" name="current_icon_url" value="<?= htmlspecialchars($committee['icon_url'] ?? '') ?>">
            <?php else: ?>
                <input type="hidden" name="add_committee" value="1">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Committee Name <span style="color:var(--accent-6)">*</span></label>
                    <input type="text" class="form-control" name="committee_name" id="committee-name" value="<?= htmlspecialchars($committee['committee_name'] ?? '') ?>" required placeholder="e.g. Technical Event Committee">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Folder Year (Uploads)</label>
                    <select name="academic_year" class="form-select">
                        <?php 
                        preg_match('/uploads\/(\d{4}-\d{4})\//', $committee['icon_url'] ?? '', $m);
                        $current_selected_year = $m[1] ?? date('Y') . '-' . (date('Y')+1);
                        for ($year = 2020; $year <= 2029; $year++) {
                            $next_year = $year + 1;
                            $academic_year_value = "$year-$next_year";
                            $selected = ($current_selected_year == $academic_year_value) ? 'selected' : '';
                            echo "<option value=\"$academic_year_value\" $selected>$academic_year_value</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Committee Icon/Logo</label>
                    <input type="file" class="form-control" name="icon_url" id="committee-icon" accept="image/*">
                    <?php if ($action === 'edit' && !empty($committee['icon_url'])): ?>
                    <div class="img-preview-wrap"><img src="<?= BASE_URL . htmlspecialchars($committee['icon_url']) ?>" class="img-preview" style="border-radius:8px" alt="Current"><span class="img-preview-filename"><?= basename($committee['icon_url']) ?></span></div>
                    <?php endif; ?>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="committees.php" class="btn-glass"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" id="committee-submit-btn" class="<?= $action === 'add' ? 'btn-success-glow' : 'btn-aurora' ?>">
                    <i class="fas fa-save"></i> <?= $action === 'add' ? 'Create Committee' : 'Update Committee' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'layout/footer.php'; ?>