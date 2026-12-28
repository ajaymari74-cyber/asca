<?php
// admin/partners.php — Modern 2026 Glass UI matching Astra Admin + Cache Sync
require_once 'layout/header.php';

$page_title = 'Partners & Collaborators';
$action     = $_GET['action'] ?? 'view';
$partner_id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$message    = '';
$partner    = [];

$upload_dir = dirname(__DIR__) . '/uploads/partners/';
$relative_upload_dir = 'uploads/partners/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_partner']) || isset($_POST['edit_partner']))) {
    $is_edit = isset($_POST['edit_partner']);
    $id      = isset($_POST['partner_id']) ? (int)$_POST['partner_id'] : null;
    $name    = trim($_POST['name'] ?? '');
    $website = trim($_POST['website_url'] ?? '');
    $type    = in_array($_POST['type'] ?? '', ['academic', 'industry', 'sponsor'], true) ? $_POST['type'] : 'industry';
    $order   = (int)($_POST['display_order'] ?? 0);
    $active  = isset($_POST['is_active']) ? 1 : 0;
    $current_logo = $_POST['current_logo_url'] ?? null;
    $logo_url = $current_logo;

    try {
        if (isset($_FILES['logo_url']) && $_FILES['logo_url']['error'] === UPLOAD_ERR_OK) {
            $new_file = uploadFile($_FILES['logo_url'], $upload_dir, $relative_upload_dir, ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'], 2 * 1024 * 1024);
            if ($new_file) {
                if ($is_edit && $current_logo) deleteFile($current_logo, dirname(__DIR__) . '/');
                $logo_url = $new_file;
            }
        }
        if ($is_edit && $id) {
            $ok = pdoExecute($pdo, "UPDATE partners SET name=?, logo_url=?, website_url=?, type=?, display_order=?, is_active=? WHERE partner_id=?",
                [$name, $logo_url, $website, $type, $order, $active, $id]);
        } else {
            $ok = pdoExecute($pdo, "INSERT INTO partners (name, logo_url, website_url, type, display_order, is_active) VALUES (?,?,?,?,?,?)",
                [$name, $logo_url, $website, $type, $order, $active]);
        }
        if ($ok) {
            invalidateCatalystCache(['home:', 'partners:']);
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Partner saved & synced to mobile app!</div>";
            $action = 'view';
        } else {
            throw new Exception('Database error while saving partner.');
        }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
        $action = $is_edit ? 'edit' : 'add';
        $partner = $_POST;
    }
}

if ($action === 'delete' && $partner_id) {
    $stmt = pdoExecute($pdo, "SELECT logo_url FROM partners WHERE partner_id = ?", [$partner_id]);
    $old = $stmt ? $stmt->fetchColumn() : null;
    if (pdoExecute($pdo, "DELETE FROM partners WHERE partner_id = ?", [$partner_id])) {
        if ($old) deleteFile($old, dirname(__DIR__) . '/');
        invalidateCatalystCache(['home:', 'partners:']);
        $message = "<div class='alert alert-success'><i class='fas fa-trash-alt'></i> Partner deleted & synced.</div>";
    }
    $action = 'view';
}

if ($action === 'edit' && $partner_id) {
    $stmt = pdoExecute($pdo, "SELECT * FROM partners WHERE partner_id = ?", [$partner_id]);
    $partner = $stmt ? $stmt->fetch() : [];
    if (!$partner) $action = 'view';
}

$partners = [];
if ($action === 'view') {
    try {
        $partners = $pdo->query("SELECT * FROM partners ORDER BY display_order ASC, name ASC")->fetchAll();
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Run the DB migration first to create <code>partners</code> table.</div>";
    }
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-green"><i class="fas fa-handshake"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Manage academic & industry partners displayed live on the portal and mobile app</p>
    </div>
    <?php if ($action === 'view'): ?>
        <a href="?action=add" class="btn-aurora"><i class="fas fa-plus"></i> Add Partner</a>
    <?php else: ?>
        <a href="partners.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back</a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-building" style="color:var(--accent-4)"></i> All Partners (<?= count($partners) ?>)</h5>
        <div class="search-bar"><i class="fas fa-search"></i><input type="text" id="table-search" placeholder="Search partners…"></div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table">
            <thead><tr><th>Logo</th><th>Partner Name</th><th>Type</th><th>Website</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($partners as $p): ?>
                <tr>
                    <td>
                        <?php if (!empty($p['logo_url'])): ?>
                            <img src="<?= BASE_URL . htmlspecialchars($p['logo_url']) ?>" alt="" style="width:68px;height:36px;object-fit:contain;background:#fff;border-radius:8px;padding:4px">
                        <?php else: ?>
                            <div style="width:44px;height:36px;border-radius:8px;background:rgba(255,255,255,.06);display:flex;align-items:center;justify-content:center;color:var(--accent-2)"><i class="fas fa-building"></i></div>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                    <td><span class="badge-glass badge-info"><?= ucfirst(htmlspecialchars($p['type'])) ?></span></td>
                    <td>
                        <?php if (!empty($p['website_url'])): ?>
                            <a href="<?= htmlspecialchars($p['website_url']) ?>" target="_blank" style="color:var(--accent-2)"><?= htmlspecialchars(parse_url($p['website_url'], PHP_URL_HOST) ?: $p['website_url']) ?></a>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><span class="badge-glass <?= ($p['is_active'] ?? 1) ? 'badge-active' : 'badge-inactive' ?>"><?= ($p['is_active'] ?? 1) ? 'Live' : 'Hidden' ?></span></td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= (int)$p['partner_id'] ?>" class="btn-icon btn-icon-edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= (int)$p['partner_id'] ?>" class="btn-icon btn-icon-delete delete-confirm"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($partners)): ?>
                    <tr><td colspan="6" style="text-align:center;padding:2.5rem;color:var(--text-muted)">No partners added yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><?= $action === 'edit' ? 'Edit Partner' : 'Add New Partner' ?></h5>
    </div>
    <div class="glass-card-body">
        <form method="POST" action="partners.php" enctype="multipart/form-data">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="edit_partner" value="1">
                <input type="hidden" name="partner_id" value="<?= (int)$partner['partner_id'] ?>">
                <input type="hidden" name="current_logo_url" value="<?= htmlspecialchars($partner['logo_url'] ?? '') ?>">
            <?php else: ?>
                <input type="hidden" name="add_partner" value="1">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Partner Name</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($partner['name'] ?? '') ?>" required></div>
                <div class="col-md-3"><label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="industry" <?= ($partner['type'] ?? '') === 'industry' ? 'selected' : '' ?>>Industry</option>
                        <option value="academic" <?= ($partner['type'] ?? '') === 'academic' ? 'selected' : '' ?>>Academic</option>
                        <option value="sponsor" <?= ($partner['type'] ?? '') === 'sponsor' ? 'selected' : '' ?>>Sponsor</option>
                    </select>
                </div>
                <div class="col-md-3"><label class="form-label">Order</label><input type="number" name="display_order" class="form-control" value="<?= (int)($partner['display_order'] ?? 0) ?>"></div>
                <div class="col-md-6"><label class="form-label">Website URL</label><input type="url" name="website_url" class="form-control" value="<?= htmlspecialchars($partner['website_url'] ?? '') ?>" placeholder="https://..."></div>
                <div class="col-md-4"><label class="form-label">Logo Image (optional)</label><input type="file" name="logo_url" class="form-control" accept="image/*"></div>
                <div class="col-md-2 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="pActive" <?= (!isset($partner['is_active']) || $partner['is_active']) ? 'checked' : '' ?>>
                        <label class="form-check-label text-light" for="pActive">Active</label>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="partners.php" class="btn-glass">Cancel</a>
                <button type="submit" class="btn-aurora"><i class="fas fa-save"></i> Save Partner</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'layout/footer.php'; ?>
