<?php
// public_html/admin/intromedia.php
// DB Table: intro_media_slider
// Columns: slider_id (PK, AI), title_caption, media_type ENUM('image','video'),
//          media_url, thumbnail_url, display_order, is_active
require_once 'layout/header.php';

$page_title = 'Homepage Slider';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$slider     = [];

// Upload dirs are dynamically defined in POST block to accommodate academic year folders
// $upload_dir = dirname(__DIR__) . '/uploads/slider/';
// $upload_rel = 'uploads/slider/';
// ── Handle POST ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_slider']) || isset($_POST['edit_slider']))) {
    $is_edit     = isset($_POST['edit_slider']);
    $original_id = $_POST['original_id'] ?? null;

    $title_caption = trim($_POST['title_caption']);
    $media_type    = $_POST['media_type'] ?? 'image';
    $display_order = (int)($_POST['display_order'] ?? 0);
    $is_active     = isset($_POST['is_active']) ? 1 : 0;
    
    $academic_year_post = trim($_POST['academic_year'] ?? '');
    $year_folder = empty($academic_year_post) ? date('Y') . '-' . (date('Y')+1) : $academic_year_post;
    $upload_dir = dirname(__DIR__) . '/uploads/' . $year_folder . '/slider/';
    $upload_rel = 'uploads/' . $year_folder . '/slider/';

    $current_media_url = $_POST['current_media_url'] ?? null;
    $current_thumb_url = $_POST['current_thumbnail_url'] ?? null;
    $media_url         = $current_media_url;
    $thumbnail_url    = $current_thumb_url;

    try {
        // Media File Upload
        if (isset($_FILES['media_url']) && $_FILES['media_url']['error'] == UPLOAD_ERR_OK) {
            $allowed = ($media_type === 'video') ? ['video/mp4'] : ['image/jpeg','image/png','image/webp'];
            $new = uploadFile($_FILES['media_url'], $upload_dir, $upload_rel, $allowed, 50 * 1024 * 1024);
            if ($new) {
                if ($is_edit && $current_media_url) deleteFile($current_media_url, dirname(__DIR__) . '/');
                $media_url = $new;
            } else { $message .= "<div class='alert alert-warning'>Media file upload failed.</div>"; }
        }

        // Thumbnail Upload
        if (isset($_FILES['thumbnail_url']) && $_FILES['thumbnail_url']['error'] == UPLOAD_ERR_OK) {
            $new = uploadFile($_FILES['thumbnail_url'], $upload_dir, $upload_rel,
                              ['image/jpeg','image/png','image/webp'], 5 * 1024 * 1024);
            if ($new) {
                if ($is_edit && $current_thumb_url) deleteFile($current_thumb_url, dirname(__DIR__) . '/');
                $thumbnail_url = $new;
            } else { $message .= "<div class='alert alert-warning'>Thumbnail upload failed.</div>"; }
        }

        if ($is_edit && $original_id) {
            $sql    = "UPDATE intro_media_slider SET title_caption=?, media_type=?, media_url=?, thumbnail_url=?, display_order=?, is_active=? WHERE slider_id=?";
            $params = [$title_caption, $media_type, $media_url, $thumbnail_url, $display_order, $is_active, $original_id];
        } else {
            $sql    = "INSERT INTO intro_media_slider (title_caption, media_type, media_url, thumbnail_url, display_order, is_active) VALUES (?,?,?,?,?,?)";
            $params = [$title_caption, $media_type, $media_url, $thumbnail_url, $display_order, $is_active];
        }

        if (pdoExecute($pdo, $sql, $params)) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Slider item saved!</div>";
            $action  = 'view';
        } else { throw new Exception("Database operation failed."); }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
        $action  = $is_edit ? 'edit' : 'add';
        $slider  = $_POST;
    }
}

// ── Handle DELETE ───────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    try {
        $stmt = pdoExecute($pdo, "SELECT media_url, thumbnail_url FROM intro_media_slider WHERE slider_id = ?", [$record_id]);
        $old  = $stmt ? $stmt->fetch() : null;
        if (pdoExecute($pdo, "DELETE FROM intro_media_slider WHERE slider_id = ?", [$record_id])) {
            if (!empty($old['media_url']))     deleteFile($old['media_url'], dirname(__DIR__) . '/');
            if (!empty($old['thumbnail_url'])) deleteFile($old['thumbnail_url'], dirname(__DIR__) . '/');
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Slider deleted.</div>";
        }
    } catch (Exception $e) { $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>"; }
    $action = 'view';
}

// ── Quick Toggle Status ────────────────────────────────────────
if ($action === 'toggle' && $record_id) {
    try {
        pdoExecute($pdo, "UPDATE intro_media_slider SET is_active = 1 - is_active WHERE slider_id = ?", [$record_id]);
    } catch (Exception $e) { }
    $action = 'view';
}

// ── Load Edit ───────────────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt   = pdoExecute($pdo, "SELECT * FROM intro_media_slider WHERE slider_id = ?", [$record_id]);
    $slider = $stmt ? $stmt->fetch() : null;
    if (!$slider) $action = 'view';
}

// ── Load All ────────────────────────────────────────────────────
if ($action === 'view') {
    $items = $pdo->query("SELECT * FROM intro_media_slider ORDER BY display_order ASC, slider_id DESC")->fetchAll();
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-amber"><i class="fas fa-play-circle"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Manage homepage hero slides (images & video highlights)</p>
    </div>
    <?php if ($action === 'view'): ?>
    <a href="?action=add" class="btn-aurora" id="add-slider-btn"><i class="fas fa-plus"></i> New Slide</a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-list" style="color:var(--accent-5)"></i> Slider Sequence (<?= count($items ?? []) ?>)</h5>
        <div class="search-bar"><i class="fas fa-search"></i><input type="text" id="table-search" placeholder="Search slides…"></div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="slider-table">
            <thead><tr><th>Preview</th><th>Title Caption</th><th>Type</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($items ?? [] as $i): ?>
                <tr>
                    <td>
                        <div style="position:relative;width:80px;height:45px;border-radius:8px;overflow:hidden;background:#000;border:1px solid var(--border-glass)">
                            <?php if ($i['media_type'] === 'image'): ?>
                                <img src="<?= BASE_URL . $i['media_url'] ?>" style="width:100%;height:100%;object-fit:cover" alt="Slide">
                            <?php else: ?>
                                <?php if($i['thumbnail_url']): ?>
                                    <img src="<?= BASE_URL . $i['thumbnail_url'] ?>" style="width:100%;height:100%;object-fit:cover;opacity:.7" alt="Video">
                                <?php endif; ?>
                                <i class="fas fa-play" style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);font-size:.7rem;color:white"></i>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td><div class="cell-primary" style="font-size:.85rem"><?= htmlspecialchars($i['title_caption'] ?? '—') ?></div></td>
                    <td><span class="badge-glass badge-info"><?= ucfirst($i['media_type']) ?></span></td>
                    <td><span class="badge-glass badge-neutral"><?= $i['display_order'] ?></span></td>
                    <td>
                        <a href="?action=toggle&id=<?= $i['slider_id'] ?>" class="badge-glass <?= $i['is_active'] ? 'badge-active' : 'badge-inactive' ?>" style="text-decoration:none;cursor:pointer">
                            <?= $i['is_active'] ? 'Active' : 'Offline' ?>
                        </a>
                    </td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= $i['slider_id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= $i['slider_id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($items)): ?><tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--text-muted)">Hero slider is empty.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-<?= $action === 'add' ? 'plus-circle' : 'pen-to-square' ?>" style="color:var(--accent-5)"></i>
            <?= $action === 'add' ? 'Create Hero Slide' : 'Edit Slide' ?>
        </h5>
        <a href="intromedia.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <form action="intromedia.php" method="POST" enctype="multipart/form-data" id="slider-form">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="original_id" value="<?= $slider['slider_id'] ?>">
                <input type="hidden" name="edit_slider" value="1">
                <input type="hidden" name="current_media_url" value="<?= htmlspecialchars($slider['media_url'] ?? '') ?>">
                <input type="hidden" name="current_thumbnail_url" value="<?= htmlspecialchars($slider['thumbnail_url'] ?? '') ?>">
            <?php else: ?>
                <input type="hidden" name="add_slider" value="1">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Media Type</label>
                    <select name="media_type" id="media-type-select" class="form-select">
                        <option value="image" <?= (($slider['media_type'] ?? 'image') == 'image') ? 'selected' : '' ?>>Photo (Hero Image)</option>
                        <option value="video" <?= (($slider['media_type'] ?? '') == 'video') ? 'selected' : '' ?>>Video Highlight (MP4)</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Main Headline Caption</label>
                    <input type="text" class="form-control" name="title_caption" value="<?= htmlspecialchars($slider['title_caption'] ?? '') ?>" placeholder="e.g. Empowering Next-Gen Engineers">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Folder Academic Year</label>
                    <select name="academic_year" class="form-select">
                        <?php 
                        preg_match('/uploads\/(\d{4}-\d{4})\//', $slider['media_url'] ?? '', $m);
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
                <div class="col-md-1">
                    <label class="form-label">Sort Order</label>
                    <input type="number" class="form-control" name="display_order" value="<?= htmlspecialchars($slider['display_order'] ?? 0) ?>">
                </div>
                <div class="col-md-2 d-flex align-items-center">
                    <div class="form-check form-switch" style="margin-top:1.8rem">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is-active" value="1" <?= ($slider['is_active'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is-active">Published</label>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Upload Hero Media (Max 50MB) <span style="color:var(--accent-6)">*</span></label>
                    <input type="file" class="form-control" name="media_url" accept="image/*,video/mp4" <?= $action === 'add' ? 'required' : '' ?>>
                    <small style="font-size:.7rem;color:var(--text-muted)">Recommended: 1920x1080 (16:9) for best visual impact.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Video Thumbnail (Optional for Video slides)</label>
                    <input type="file" class="form-control" name="thumbnail_url" accept="image/*">
                </div>
            </div>

            <?php if ($action === 'edit'): ?>
                <div class="mt-4 p-3 border border-glass rounded">
                    <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:.5rem">Live Media Preview:</div>
                    <div style="display:flex;gap:1.5rem">
                        <?php if($slider['media_url']): ?>
                            <div style="width:160px">
                                <div style="font-size:.65rem;font-weight:700;margin-bottom:.3rem">SOURCE</div>
                                <?php if($slider['media_type'] == 'image'): ?>
                                    <img src="<?= BASE_URL . $slider['media_url'] ?>" class="img-preview" style="border-radius:8px" alt="Live Source">
                                <?php else: ?>
                                    <div class="img-preview-placeholder" style="border-radius:8px"><i class="fas fa-video"></i></div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if($slider['thumbnail_url']): ?>
                            <div style="width:160px">
                                <div style="font-size:.65rem;font-weight:700;margin-bottom:.3rem">THUMBNAIL (POSTER)</div>
                                <img src="<?= BASE_URL . $slider['thumbnail_url'] ?>" class="img-preview" style="border-radius:8px" alt="Thumb">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div style="display:flex;justify-content:space-between;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="intromedia.php" class="btn-glass"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" id="slider-submit-btn" class="<?= $action === 'add' ? 'btn-success-glow' : 'btn-aurora' ?>">
                    <i class="fas fa-save"></i> <?= $action === 'add' ? 'Publish Slide' : 'Update Hero Slide' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'layout/footer.php'; ?>