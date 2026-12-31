<?php
// public_html/admin/marquee_announcements.php
// DB Table: marquee_announcements
// Columns: marquee_id, text_content, display_priority, is_active, created_at
require_once 'layout/header.php';

$page_title = 'Marquee (Scrolling) News';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$marquee    = [];

// ── Handle POST ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_marquee']) || isset($_POST['edit_marquee']))) {
    $is_edit     = isset($_POST['edit_marquee']);
    $original_id = $_POST['original_id'] ?? null;

    $text_content     = trim($_POST['text_content']);
    $display_priority = (int)($_POST['display_priority'] ?? 1);
    $is_active        = isset($_POST['is_active']) ? 1 : 0;

    try {
        if ($is_edit && $original_id) {
            $sql    = "UPDATE marquee_announcements SET text_content=?, display_priority=?, is_active=? WHERE marquee_id=?";
            $params = [$text_content, $display_priority, $is_active, $original_id];
        } else {
            $sql    = "INSERT INTO marquee_announcements (text_content, display_priority, is_active) VALUES (?,?,?)";
            $params = [$text_content, $display_priority, $is_active];
        }

        if (pdoExecute($pdo, $sql, $params)) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Scrolling news saved!</div>";
            $action  = 'view';
        } else { throw new Exception("Database failed."); }
    } catch (Exception $e) { $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>"; }
}

// ── Handle DELETE ───────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    pdoExecute($pdo, "DELETE FROM marquee_announcements WHERE marquee_id = ?", [$record_id]);
    $action = 'view';
}

// ── Load All ────────────────────────────────────────────────────
if ($action === 'view') {
    $items = $pdo->query("SELECT * FROM marquee_announcements ORDER BY display_priority DESC, created_at DESC")->fetchAll();
}

// ── Load Edit ──────────────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt    = pdoExecute($pdo, "SELECT * FROM marquee_announcements WHERE marquee_id = ?", [$record_id]);
    $marquee = $stmt ? $stmt->fetch() : null;
    if (!$marquee) $action = 'view';
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title"><span class="page-title-icon bg-aurora"><i class="fas fa-ellipsis-h"></i></span> <?= $page_title ?></h1>
        <p class="page-subtitle">Manage scrolling text displayed on the website ticker</p>
    </div>
    <?php if ($action === 'view'): ?><a href="?action=add" class="btn-aurora"><i class="fas fa-plus"></i> Add Scrolling News</a><?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="table-responsive-glass">
        <table class="astra-table">
            <thead><tr><th>Scroll Priority</th><th>Content</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($items ?? [] as $i): ?>
                <tr>
                    <td><span class="badge-glass badge-info">P-<?= $i['display_priority'] ?></span></td>
                    <td><div class="cell-primary"><?= htmlspecialchars($i['text_content']) ?></div></td>
                    <td><span class="badge-glass <?= $i['is_active'] ? 'badge-active' : 'badge-neutral' ?>"><?= $i['is_active'] ? 'Scrolling' : 'Paused' ?></span></td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= $i['marquee_id'] ?>" class="btn-icon btn-icon-edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= $i['marquee_id'] ?>" class="btn-icon btn-icon-delete delete-confirm"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php elseif ($action === 'add' || $action === 'edit'): ?>
<div class="glass-card">
    <div class="glass-card-header"><h5 class="glass-card-title"><?= $action === 'add' ? 'New Scroll Item' : 'Edit Item' ?></h5></div>
    <div class="glass-card-body">
        <form action="marquee_announcements.php" method="POST">
            <?php if ($action === 'edit'): ?><input type="hidden" name="original_id" value="<?= $marquee['marquee_id'] ?>"><input type="hidden" name="edit_marquee" value="1"><?php else: ?><input type="hidden" name="add_marquee" value="1"><?php endif; ?>
            <div class="row g-3">
                <div class="col-md-10"><label class="form-label">Scrolling Text Content <span style="color:var(--accent-6)">*</span></label><input type="text" class="form-control" name="text_content" value="<?= htmlspecialchars($marquee['text_content'] ?? '') ?>" required></div>
                <div class="col-md-2"><label class="form-label">Priority</label><input type="number" class="form-control" name="display_priority" value="<?= $marquee['display_priority'] ?? 1 ?>"></div>
                <div class="col-md-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" id="sc-active" value="1" <?= ($marquee['is_active'] ?? 1) ? 'checked' : '' ?>><label class="form-check-label" for="sc-active">Include in marquee</label></div></div>
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="marquee_announcements.php" class="btn-glass">Cancel</a>
                <button type="submit" class="btn-aurora">Save Marquee Item</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
<?php require_once 'layout/footer.php'; ?>
