<?php
// admin/settings.php — Manage App Settings (About/History/Vision/Mission/Contact) & Social Media Links
require_once 'layout/header.php';

$page_title = 'App Settings & Social';
$message = '';

// Handle App Settings Save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    try {
        $stmt = $pdo->prepare(
            "INSERT INTO app_settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
        );
        foreach (($_POST['settings'] ?? []) as $key => $val) {
            $cleanKey = preg_replace('/[^a-z0-9_]/i', '', $key);
            if ($cleanKey !== '') {
                $stmt->execute([$cleanKey, trim((string)$val)]);
            }
        }
        invalidateCatalystCache(['home:', 'settings:']);
        $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> App settings updated & instantly reflected in the mobile app!</div>";
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

// Handle Social Link Save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_social'])) {
    $sid    = (int)($_POST['social_id'] ?? 0);
    $plat   = trim($_POST['platform'] ?? '');
    $handle = trim($_POST['handle'] ?? '');
    $url    = trim($_POST['url'] ?? '');
    $icon   = trim($_POST['icon_key'] ?? 'globe');
    $act    = trim($_POST['action_label'] ?? 'Open');
    $order  = (int)($_POST['display_order'] ?? 0);
    $active = isset($_POST['is_active']) ? 1 : 0;

    if ($plat && $url) {
        if ($sid) {
            pdoExecute($pdo, "UPDATE social_links SET platform=?, handle=?, url=?, icon_key=?, action_label=?, display_order=?, is_active=? WHERE social_id=?",
                [$plat, $handle, $url, $icon, $act, $order, $active, $sid]);
        } else {
            pdoExecute($pdo, "INSERT INTO social_links (platform, handle, url, icon_key, action_label, display_order, is_active) VALUES (?,?,?,?,?,?,?)",
                [$plat, $handle, $url, $icon, $act, $order, $active]);
        }
        invalidateCatalystCache(['home:', 'social:']);
        $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Social link saved & synced!</div>";
    }
}

// Handle Social Delete
if (($_GET['action'] ?? '') === 'delete_social' && isset($_GET['id'])) {
    pdoExecute($pdo, "DELETE FROM social_links WHERE social_id = ?", [(int)$_GET['id']]);
    invalidateCatalystCache(['home:', 'social:']);
    $message = "<div class='alert alert-success'><i class='fas fa-trash-alt'></i> Social link removed.</div>";
}

// Fetch current settings & social links
$settings = [];
$social_links = [];
try {
    foreach ($pdo->query("SELECT setting_key, setting_value FROM app_settings")->fetchAll() as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    $social_links = $pdo->query("SELECT * FROM social_links ORDER BY display_order ASC, social_id ASC")->fetchAll();
} catch (PDOException $e) {
    $message = "<div class='alert alert-danger'>Run the DB migration first to create <code>app_settings</code> & <code>social_links</code> tables.</div>";
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-aurora"><i class="fas fa-sliders"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Edit live content for your Flutter mobile app (About, Vision, Mission, Contact & Social Links)</p>
    </div>
</div>

<?= $message ?>

<form method="POST" action="settings.php">
    <input type="hidden" name="save_settings" value="1">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="glass-card h-100">
                <div class="glass-card-header">
                    <h5 class="glass-card-title"><i class="fas fa-building-columns" style="color:var(--accent-1)"></i> Identity & Contact Info</h5>
                </div>
                <div class="glass-card-body">
                    <div class="mb-3">
                        <label class="form-label">App Title</label>
                        <input type="text" name="settings[app_title]" class="form-control" value="<?= htmlspecialchars($settings['app_title'] ?? 'ASCA') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tagline</label>
                        <input type="text" name="settings[app_tagline]" class="form-control" value="<?= htmlspecialchars($settings['app_tagline'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">College Name</label>
                        <input type="text" name="settings[college_name]" class="form-control" value="<?= htmlspecialchars($settings['college_name'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">College Address</label>
                        <textarea name="settings[college_address]" class="form-control" rows="2"><?= htmlspecialchars($settings['college_address'] ?? '') ?></textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="settings[college_phone]" class="form-control" value="<?= htmlspecialchars($settings['college_phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Official Email</label>
                            <input type="email" name="settings[college_email]" class="form-control" value="<?= htmlspecialchars($settings['college_email'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Association Website URL</label>
                            <input type="url" name="settings[website_url]" class="form-control" value="<?= htmlspecialchars($settings['website_url'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Library / College URL</label>
                            <input type="url" name="settings[library_url]" class="form-control" value="<?= htmlspecialchars($settings['library_url'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="glass-card h-100">
                <div class="glass-card-header">
                    <h5 class="glass-card-title"><i class="fas fa-compass" style="color:var(--accent-2)"></i> History, Vision, Mission & About</h5>
                </div>
                <div class="glass-card-body">
                    <div class="mb-3">
                        <label class="form-label">Our History Content</label>
                        <textarea name="settings[history_body]" class="form-control" rows="2"><?= htmlspecialchars($settings['history_body'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Our Vision Content</label>
                        <textarea name="settings[vision_body]" class="form-control" rows="2"><?= htmlspecialchars($settings['vision_body'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Our Mission Content</label>
                        <textarea name="settings[mission_body]" class="form-control" rows="2"><?= htmlspecialchars($settings['mission_body'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">About ASCA (Paragraph 1)</label>
                        <textarea name="settings[about_astra_p1]" class="form-control" rows="2"><?= htmlspecialchars($settings['about_astra_p1'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">About ASCA (Paragraph 2)</label>
                        <textarea name="settings[about_astra_p2]" class="form-control" rows="2"><?= htmlspecialchars($settings['about_astra_p2'] ?? '') ?></textarea>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn-aurora"><i class="fas fa-save"></i> Save & Sync All Settings</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Social Links Manager -->
<div class="glass-card mt-4">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-share-nodes" style="color:var(--accent-6)"></i> Social Media Links (Synced to Mobile App)</h5>
    </div>
    <div class="glass-card-body">
        <div class="table-responsive-glass mb-4">
            <table class="astra-table">
                <thead><tr><th>Order</th><th>Platform</th><th>Handle</th><th>URL</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($social_links as $sl): ?>
                    <tr>
                        <td><?= (int)$sl['display_order'] ?></td>
                        <td><strong><?= htmlspecialchars($sl['platform']) ?></strong></td>
                        <td><?= htmlspecialchars($sl['handle'] ?? '—') ?></td>
                        <td style="max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><a href="<?= htmlspecialchars($sl['url']) ?>" target="_blank" style="color:var(--accent-2)"><?= htmlspecialchars($sl['url']) ?></a></td>
                        <td><span class="badge-glass <?= $sl['is_active'] ? 'badge-active' : 'badge-inactive' ?>"><?= $sl['is_active'] ? 'Live' : 'Hidden' ?></span></td>
                        <td>
                            <a href="?action=delete_social&id=<?= (int)$sl['social_id'] ?>" class="btn-icon btn-icon-delete delete-confirm"><i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <form method="POST" action="settings.php" class="row g-3 align-items-end">
            <input type="hidden" name="save_social" value="1">
            <div class="col-md-2"><label class="form-label">Platform</label><input type="text" name="platform" class="form-control" placeholder="GitHub" required></div>
            <div class="col-md-2"><label class="form-label">Handle</label><input type="text" name="handle" class="form-control" placeholder="@asca"></div>
            <div class="col-md-4"><label class="form-label">URL</label><input type="url" name="url" class="form-control" placeholder="https://..." required></div>
            <div class="col-md-1"><label class="form-label">Icon</label>
                <select name="icon_key" class="form-select">
                    <option value="instagram">IG</option><option value="linkedin">IN</option>
                    <option value="x">X</option><option value="facebook">FB</option>
                    <option value="youtube">YT</option><option value="github">GH</option><option value="globe">Web</option>
                </select>
            </div>
            <div class="col-md-1"><label class="form-label">Order</label><input type="number" name="display_order" class="form-control" value="6"></div>
            <input type="hidden" name="is_active" value="1">
            <input type="hidden" name="action_label" value="Open">
            <div class="col-md-2"><button type="submit" class="btn-aurora w-100 justify-content-center"><i class="fas fa-plus"></i> Add Link</button></div>
        </form>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>
