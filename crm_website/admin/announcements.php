<?php
// public_html/admin/announcements.php
// DB Table: announcements
// Columns: announcement_id (PK, AI), category ENUM('Important','Event','Academic','Career'), 
//          title, description, posted_date, icon_type, is_active
require_once 'layout/header.php';

$page_title = 'Official Announcements';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$ann        = [];

// ENUM categories from SQL
$categories = ['Important', 'Event', 'Academic', 'Career'];

// ── Handle POST ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_ann']) || isset($_POST['edit_ann']))) {
    $is_edit     = isset($_POST['edit_ann']);
    $original_id = $_POST['original_id'] ?? null;

    $category    = $_POST['category'];
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $posted_date = !empty($_POST['posted_date']) ? $_POST['posted_date'] : date('Y-m-d');
    $icon_type   = trim($_POST['icon_type'] ?? 'bullhorn');
    $is_active   = isset($_POST['is_active']) ? 1 : 0;

    try {
        if ($is_edit && $original_id) {
            $sql    = "UPDATE announcements SET category=?, title=?, description=?, posted_date=?, icon_type=?, is_active=? WHERE announcement_id=?";
            $params = [$category, $title, $description, $posted_date, $icon_type, $is_active, $original_id];
        } else {
            $sql    = "INSERT INTO announcements (category, title, description, posted_date, icon_type, is_active) VALUES (?,?,?,?,?,?)";
            $params = [$category, $title, $description, $posted_date, $icon_type, $is_active];
        }

        if (pdoExecute($pdo, $sql, $params)) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Announcement saved!</div>";
            $action  = 'view';
        } else { throw new Exception("Database operation failed."); }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
        $action  = $is_edit ? 'edit' : 'add';
        $ann     = $_POST;
    }
}

// ── Handle DELETE ───────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    try {
        if (pdoExecute($pdo, "DELETE FROM announcements WHERE announcement_id = ?", [$record_id])) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Announcement deleted.</div>";
        }
    } catch (Exception $e) { $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>"; }
    $action = 'view';
}

// ── Toggle Active ─────────────────────────────────────────────
if ($action === 'toggle' && $record_id) {
    try {
        pdoExecute($pdo, "UPDATE announcements SET is_active = 1 - is_active WHERE announcement_id = ?", [$record_id]);
    } catch (Exception $e) { }
    $action = 'view';
}

// ── Load Edit ───────────────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt = pdoExecute($pdo, "SELECT * FROM announcements WHERE announcement_id = ?", [$record_id]);
    $ann = $stmt ? $stmt->fetch() : null;
    if (!$ann) $action = 'view';
}

// ── Load All ────────────────────────────────────────────────────
if ($action === 'view') {
    $announcements = $pdo->query("SELECT * FROM announcements ORDER BY posted_date DESC, announcement_id DESC")->fetchAll();
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-amber"><i class="fas fa-bullhorn"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Publish news, alerts, and academic updates to the dashboard</p>
    </div>
    <?php if ($action === 'view'): ?>
    <a href="?action=add" class="btn-aurora" id="add-ann-btn"><i class="fas fa-plus"></i> New Announcement</a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-list" style="color:var(--accent-5)"></i> Active Board (<?= count($announcements ?? []) ?>)</h5>
        <div class="search-bar"><i class="fas fa-search"></i><input type="text" id="table-search" placeholder="Search…"></div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="ann-table">
            <thead><tr><th>Category</th><th>Details</th><th>Posted Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($announcements ?? [] as $a): ?>
                <tr>
                    <td>
                        <?php
                        $cat_color = match($a['category']) {
                            'Important' => 'badge-inactive', // Red-ish/Orange
                            'Event'     => 'badge-active',   // Blue/Green
                            'Academic'  => 'badge-info',     // Cyan
                            'Career'    => 'badge-purple',   // Purple
                            default     => 'badge-neutral'
                        };
                        ?>
                        <span class="badge-glass <?= $cat_color ?>"><?= $a['category'] ?></span>
                    </td>
                    <td>
                        <div class="cell-primary"><?= htmlspecialchars($a['title']) ?></div>
                        <div class="cell-muted" style="max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($a['description']) ?></div>
                    </td>
                    <td><?= date('M j, Y', strtotime($a['posted_date'])) ?></td>
                    <td>
                        <a href="?action=toggle&id=<?= $a['announcement_id'] ?>" style="text-decoration:none">
                            <span class="badge-glass <?= $a['is_active'] ? 'badge-active' : 'badge-neutral' ?>">
                                <?= $a['is_active'] ? 'Published' : 'Hidden' ?>
                            </span>
                        </a>
                    </td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= $a['announcement_id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= $a['announcement_id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($announcements)): ?><tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--text-muted)">No announcements yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-<?= $action === 'add' ? 'plus-circle' : 'pen-to-square' ?>" style="color:var(--accent-5)"></i>
            <?= $action === 'add' ? 'Post New Announcement' : 'Edit Announcement' ?>
        </h5>
        <a href="announcements.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <form action="announcements.php" method="POST" id="ann-form">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="original_id" value="<?= $ann['announcement_id'] ?>">
                <input type="hidden" name="edit_ann" value="1">
            <?php else: ?>
                <input type="hidden" name="add_ann" value="1">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Category <span style="color:var(--accent-6)">*</span></label>
                    <select name="category" class="form-select" required>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= (($ann['category'] ?? '') == $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Title / Headline <span style="color:var(--accent-6)">*</span></label>
                    <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($ann['title'] ?? '') ?>" required placeholder="e.g. Campus Placement Drive 2025">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Posted Date</label>
                    <input type="date" class="form-control" name="posted_date" value="<?= htmlspecialchars($ann['posted_date'] ?? date('Y-m-d')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Icon (FontAwesome Class)</label>
                    <input type="text" class="form-control" name="icon_type" value="<?= htmlspecialchars($ann['icon_type'] ?? 'bullhorn') ?>" placeholder="e.g. bullhorn, info-circle">
                </div>
                <div class="col-md-4 d-flex align-items-center">
                    <div class="form-check form-switch" style="margin-top:1.8rem">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is-active" value="1" <?= ($ann['is_active'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is-active">Published & Active</label>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Detailed Content <span style="color:var(--accent-6)">*</span></label>
                    <textarea class="form-control" name="description" rows="6" required placeholder="Write the full announcement details here…"><?= htmlspecialchars($ann['description'] ?? '') ?></textarea>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="announcements.php" class="btn-glass"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" class="btn-success-glow">
                    <i class="fas fa-save"></i> <?= $action === 'add' ? 'Post Announcement' : 'Update Post' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'layout/footer.php'; ?>