<?php
// admin/logos.php — Manage ASCA Main Logo & Emblem Versions (v1 / v2 / v3)
require_once 'layout/header.php';

$page_title = 'Brand Logos (Main & Versions)';
$message = '';
$upload_dir = dirname(__DIR__) . '/uploads/logos/';
$rel_dir = 'uploads/logos/';

// Handle ADD / UPDATE logo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_logo'])) {
    $logo_id = (int)($_POST['logo_id'] ?? 0);
    $version = trim($_POST['version_label'] ?? '');
    $title   = trim($_POST['title'] ?? '');
    $desc    = trim($_POST['description'] ?? '');
    $order   = (int)($_POST['display_order'] ?? 0);
    $is_main = isset($_POST['is_main']) ? 1 : 0;
    $active  = isset($_POST['is_active']) ? 1 : 0;
    $logo_url = trim($_POST['current_logo_url'] ?? '');

    if (isset($_FILES['logo_file']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
        $uploaded = uploadFile($_FILES['logo_file'], $upload_dir, $rel_dir, ['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'], 5 * 1024 * 1024);
        if ($uploaded) $logo_url = $uploaded;
    }

    if ($version && $title && $logo_url) {
        try {
            if ($is_main) {
                $pdo->exec("UPDATE brand_logos SET is_main = 0");
                pdoExecute($pdo, "INSERT INTO app_settings (setting_key, setting_value) VALUES ('main_logo_url', ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)", [$logo_url]);
            }
            if ($logo_id) {
                pdoExecute($pdo, "UPDATE brand_logos SET version_label=?, title=?, description=?, logo_url=?, is_main=?, display_order=?, is_active=? WHERE logo_id=?",
                    [$version, $title, $desc, $logo_url, $is_main, $order, $active, $logo_id]);
            } else {
                pdoExecute($pdo, "INSERT INTO brand_logos (version_label, title, description, logo_url, is_main, display_order, is_active) VALUES (?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE title=VALUES(title), description=VALUES(description), logo_url=VALUES(logo_url), is_main=VALUES(is_main)",
                    [$version, $title, $desc, $logo_url, $is_main, $order, $active]);
            }
            invalidateCatalystCache(['home:', 'logos:', 'settings:']);
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Logo updated & reflected on CRM and ASCA Mobile App!</div>";
        } catch (Exception $e) {
            $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Version label, title, and logo image are required.</div>";
    }
}

// Quick set Main
if (($_GET['action'] ?? '') === 'set_main' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = pdoExecute($pdo, "SELECT logo_url FROM brand_logos WHERE logo_id = ?", [$id]);
    $url = $stmt ? $stmt->fetchColumn() : '';
    if ($url) {
        $pdo->exec("UPDATE brand_logos SET is_main = 0");
        pdoExecute($pdo, "UPDATE brand_logos SET is_main = 1, is_active = 1 WHERE logo_id = ?", [$id]);
        pdoExecute($pdo, "INSERT INTO app_settings (setting_key, setting_value) VALUES ('main_logo_url', ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)", [$url]);
        invalidateCatalystCache(['home:', 'logos:', 'settings:']);
        $message = "<div class='alert alert-success'><i class='fas fa-star'></i> Main logo switched successfully!</div>";
    }
}

// Delete logo
if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
    pdoExecute($pdo, "DELETE FROM brand_logos WHERE logo_id = ? AND is_main = 0", [(int)$_GET['id']]);
    invalidateCatalystCache(['home:', 'logos:']);
    $message = "<div class='alert alert-success'><i class='fas fa-trash-alt'></i> Logo version deleted.</div>";
}

$logos = [];
try {
    $logos = $pdo->query("SELECT * FROM brand_logos ORDER BY is_main DESC, display_order ASC")->fetchAll();
} catch (PDOException $e) {
    $message = "<div class='alert alert-danger'>Run <code>database/asca_complete_migration_and_seed.sql</code> first to create <code>brand_logos</code> table.</div>";
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-pink"><i class="fas fa-swatchbook"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Manage the Official Main Logo and emblem versions (v1, v2, v3) across CRM &amp; Mobile App</p>
    </div>
</div>

<?= $message ?>

<!-- Live Logo Gallery -->
<div class="row g-4 mb-4">
    <?php foreach ($logos as $lg): ?>
    <div class="col-md-6 col-xl-3">
        <div class="glass-card h-100 text-center p-4" style="<?= $lg['is_main'] ? 'border-color:rgba(16,185,129,.55);box-shadow:0 0 28px rgba(16,185,129,.18)' : '' ?>">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge-glass badge-info"><?= htmlspecialchars($lg['version_label']) ?></span>
                <?php if ($lg['is_main']): ?>
                    <span class="badge-glass badge-active"><i class="fas fa-star"></i> MAIN</span>
                <?php endif; ?>
            </div>
            <div class="mb-3 d-flex align-items-center justify-content-center" style="height:110px">
                <img src="<?= BASE_URL . htmlspecialchars($lg['logo_url']) ?>" alt="<?= htmlspecialchars($lg['title']) ?>"
                     style="max-height:105px;max-width:105px;object-fit:contain;border-radius:16px"
                     onerror="this.src='<?= BASE_URL ?>assets/ASCA_logo.png'">
            </div>
            <h6 class="fw-bold text-white mb-1"><?= htmlspecialchars($lg['title']) ?></h6>
            <p class="small text-muted mb-3"><?= htmlspecialchars($lg['description'] ?? '') ?></p>
            <div class="d-flex gap-2 justify-content-center">
                <?php if (!$lg['is_main']): ?>
                    <a href="?action=set_main&id=<?= (int)$lg['logo_id'] ?>" class="btn-aurora" style="padding:.4rem .8rem;font-size:.75rem">Set Main</a>
                    <a href="?action=delete&id=<?= (int)$lg['logo_id'] ?>" class="btn-icon btn-icon-delete delete-confirm"><i class="fas fa-trash-alt"></i></a>
                <?php else: ?>
                    <span class="small text-success fw-semibold"><i class="fas fa-check-circle"></i> Active Main Logo</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Upload / Update Logo Form -->
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-cloud-arrow-up" style="color:var(--accent-1)"></i> Add or Update Logo Version</h5>
    </div>
    <div class="glass-card-body">
        <form method="POST" action="logos.php" enctype="multipart/form-data" class="row g-3">
            <input type="hidden" name="save_logo" value="1">
            <div class="col-md-2">
                <label class="form-label">Version</label>
                <select name="version_label" class="form-select" required>
                    <option value="Main">Main</option>
                    <option value="v1">v1</option>
                    <option value="v2">v2</option>
                    <option value="v3">v3</option>
                    <option value="v4">v4</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Logo Title</label>
                <input type="text" name="title" class="form-control" placeholder="e.g., ASCA Official Logo" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Upload Logo File (PNG/SVG/WEBP)</label>
                <input type="file" name="logo_file" class="form-control" accept="image/*">
            </div>
            <div class="col-md-5">
                <label class="form-label">Or Existing Path / URL</label>
                <input type="text" name="current_logo_url" class="form-control" value="assets/ASCA_logo.png">
            </div>
            <div class="col-md-4">
                <label class="form-label">Short Description</label>
                <input type="text" name="description" class="form-control" placeholder="Shown on About Us emblem showcase">
            </div>
            <div class="col-md-1">
                <label class="form-label">Order</label>
                <input type="number" name="display_order" class="form-control" value="1">
            </div>
            <div class="col-md-2 d-flex flex-column justify-content-end gap-1">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_main" id="lgMain">
                    <label class="form-check-label text-light small" for="lgMain">Set as Main</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="lgActive" checked>
                    <label class="form-check-label text-light small" for="lgActive">Active</label>
                </div>
            </div>
            <div class="col-12 text-end mt-3">
                <button type="submit" class="btn-aurora"><i class="fas fa-save"></i> Save &amp; Sync Logo</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>
