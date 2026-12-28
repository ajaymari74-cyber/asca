<?php
// public_html/admin/gallery.php
// DB Table: gallery
// Columns: media_id (PK, AI), media_type ENUM('image','video'), file_url,
//          thumbnail_url, caption, category, academic_year, uploaded_at
require_once 'layout/header.php';

$page_title = 'Gallery Management';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$item       = [];

$upload_dir_base = dirname(__DIR__) . '/uploads/';
$upload_rel_base = 'uploads/';

// Categories mapping (optional but helpful)
$categories = ['Events', 'Seminars', 'Workshops', 'Campus Life', 'Alumni Meet', 'Others'];

// ── Handle POST ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_media']) || isset($_POST['edit_media']))) {
    $is_edit     = isset($_POST['edit_media']);
    $original_id = $_POST['original_id'] ?? null;

    $media_type    = $_POST['media_type'] ?? 'image';
    $caption       = trim($_POST['caption']);
    $category      = trim($_POST['category']);
    $academic_year = trim($_POST['academic_year']);

    $current_file_url = $_POST['current_file_url'] ?? null;
    $current_thumb_url = $_POST['current_thumbnail_url'] ?? null;
    
    // Dynamic year-based folders
    $type_folder = ($media_type === 'video') ? 'videos' : 'images';
    $upload_dir = dirname(__DIR__) . '/uploads/' . $academic_year . '/' . $type_folder . '/';
    $upload_rel = 'uploads/' . $academic_year . '/' . $type_folder . '/';

    try {
        $allowed = $media_type === 'video' ? ['video/mp4'] : ['image/jpeg','image/png','image/webp'];
        
        // Thumbnail Upload (usually single, even if multiple main files)
        $thumbnail_url = $current_thumb_url;
        if (isset($_FILES['thumbnail_url']) && $_FILES['thumbnail_url']['error'] == UPLOAD_ERR_OK) {
            $new = uploadFile($_FILES['thumbnail_url'], $upload_dir, $upload_rel, ['image/jpeg','image/png','image/webp'], 5 * 1024 * 1024);
            if ($new) {
                if ($is_edit && $current_thumb_url) deleteFile($current_thumb_url, dirname(__DIR__) . '/');
                $thumbnail_url = $new;
            } else { $message .= "<div class='alert alert-warning'>Thumbnail upload failed.</div>"; }
        }

        if ($is_edit) {
            $file_url = $current_file_url;
            if (isset($_FILES['file_urls']) && is_array($_FILES['file_urls']['error']) && $_FILES['file_urls']['error'][0] == UPLOAD_ERR_OK) {
                $file_arr = [
                    'name' => $_FILES['file_urls']['name'][0],
                    'type' => $_FILES['file_urls']['type'][0],
                    'tmp_name' => $_FILES['file_urls']['tmp_name'][0],
                    'error' => $_FILES['file_urls']['error'][0],
                    'size' => $_FILES['file_urls']['size'][0]
                ];
                $new = uploadFile($file_arr, $upload_dir, $upload_rel, $allowed, 50 * 1024 * 1024);
                if ($new) {
                    if ($current_file_url) deleteFile($current_file_url, dirname(__DIR__) . '/');
                    $file_url = $new;
                } else { $message .= "<div class='alert alert-warning'>File upload failed.</div>"; }
            }
            
            $sql    = "UPDATE gallery SET media_type=?, file_url=?, thumbnail_url=?, caption=?, category=?, academic_year=? WHERE media_id=?";
            $params = [$media_type, $file_url, $thumbnail_url, $caption, $category, $academic_year, $original_id];
            
            if (pdoExecute($pdo, $sql, $params)) {
                invalidateCatalystCache(['gallery:', 'home:']);
                $message .= "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Gallery item updated &amp; synced!</div>";
                $action  = 'view';
            } else { throw new Exception("Database operation failed."); }
            
        } else {
            // Add Mode - Handle Single-Click Multiple Files Upload
            if (isset($_FILES['file_urls']) && is_array($_FILES['file_urls']['error']) && !empty($_FILES['file_urls']['name'][0])) {
                $success_count = 0;
                $skipped_count = 0;
                $file_count = count($_FILES['file_urls']['name']);
                $allowed_multi = ['image/jpeg','image/png','image/webp','image/gif','video/mp4','video/webm'];
                
                for ($i = 0; $i < $file_count; $i++) {
                    if ($_FILES['file_urls']['error'][$i] === UPLOAD_ERR_OK) {
                        $detected_type = $_FILES['file_urls']['type'][$i] ?? '';
                        $is_video_file = str_starts_with($detected_type, 'video/');
                        $actual_type = $is_video_file ? 'video' : $media_type;
                        $sub_folder = ($actual_type === 'video') ? 'videos' : 'images';
                        $target_dir_i = dirname(__DIR__) . '/uploads/' . $academic_year . '/' . $sub_folder . '/';
                        $target_rel_i = 'uploads/' . $academic_year . '/' . $sub_folder . '/';

                        $file_arr = [
                            'name' => $_FILES['file_urls']['name'][$i],
                            'type' => $detected_type,
                            'tmp_name' => $_FILES['file_urls']['tmp_name'][$i],
                            'error' => $_FILES['file_urls']['error'][$i],
                            'size' => $_FILES['file_urls']['size'][$i]
                        ];
                        
                        $file_url = uploadFile($file_arr, $target_dir_i, $target_rel_i, $allowed_multi, 50 * 1024 * 1024);
                        if ($file_url) {
                            $item_caption = $caption !== '' ? ($file_count > 1 ? "$caption #" . ($i + 1) : $caption) : pathinfo($file_arr['name'], PATHINFO_FILENAME);
                            $sql    = "INSERT INTO gallery (media_type, file_url, thumbnail_url, caption, category, academic_year) VALUES (?,?,?,?,?,?)";
                            $params = [$actual_type, $file_url, $thumbnail_url, $item_caption, $category, $academic_year];
                            if (pdoExecute($pdo, $sql, $params)) {
                                $success_count++;
                            } else {
                                $skipped_count++;
                            }
                        } else {
                            $skipped_count++;
                        }
                    } else {
                        $skipped_count++;
                    }
                }
                
                if ($success_count > 0) {
                    invalidateCatalystCache(['gallery:', 'home:']);
                    $extra = $skipped_count > 0 ? " ($skipped_count skipped)" : '';
                    $message .= "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Successfully uploaded <strong>$success_count</strong> media item(s)$extra &amp; synced to mobile app!</div>";
                    $action = 'view';
                } else {
                    $message .= "<div class='alert alert-warning'>No valid files were uploaded. Please check file types (JPG/PNG/WEBP/MP4) and sizes (max 50MB).</div>";
                }
            } else {
                throw new Exception("No files selected or invalid upload.");
            }
        }
    } catch (Exception $e) {
        $message .= "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
        $action  = $is_edit ? 'edit' : 'add';
        $item    = $_POST;
    }
}

// ── Handle DELETE ───────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    try {
        $stmt = pdoExecute($pdo, "SELECT file_url, thumbnail_url FROM gallery WHERE media_id = ?", [$record_id]);
        $old  = $stmt ? $stmt->fetch() : null;
        if (pdoExecute($pdo, "DELETE FROM gallery WHERE media_id = ?", [$record_id])) {
            if (!empty($old['file_url']))      deleteFile($old['file_url'], dirname(__DIR__) . '/');
            if (!empty($old['thumbnail_url'])) deleteFile($old['thumbnail_url'], dirname(__DIR__) . '/');
            invalidateCatalystCache(['gallery:', 'home:']);
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Item deleted &amp; synced.</div>";
        }
    } catch (Exception $e) { $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>"; }
    $action = 'view';
}

// ── Load Edit ───────────────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt = pdoExecute($pdo, "SELECT * FROM gallery WHERE media_id = ?", [$record_id]);
    $item = $stmt ? $stmt->fetch() : null;
    if (!$item) $action = 'view';
}

// ── Load All ────────────────────────────────────────────────────
if ($action === 'view') {
    $gallery = $pdo->query("SELECT * FROM gallery ORDER BY academic_year DESC, uploaded_at DESC")->fetchAll();
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-green"><i class="fas fa-images"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Manage campus photos, seminar videos, and event highlights</p>
    </div>
    <?php if ($action === 'view'): ?>
    <a href="?action=add" class="btn-aurora" id="add-gallery-btn"><i class="fas fa-plus"></i> Add Gallery Media</a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-list" style="color:var(--accent-4)"></i> Media Library (<?= count($gallery ?? []) ?>)</h5>
        <div class="search-bar"><i class="fas fa-search"></i><input type="text" id="table-search" placeholder="Search gallery…"></div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="gallery-table">
            <thead><tr><th>Preview</th><th>Category</th><th>Type</th><th>Caption</th><th>Year</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($gallery ?? [] as $m): ?>
                <tr>
                    <td>
                        <div style="position:relative;width:60px;height:40px;border-radius:6px;overflow:hidden;background:#000">
                            <?php if ($m['media_type'] === 'image'): ?>
                                <img src="<?= BASE_URL . $m['file_url'] ?>" style="width:100%;height:100%;object-fit:cover" alt="Thumb">
                            <?php else: ?>
                                <?php if($m['thumbnail_url']): ?>
                                    <img src="<?= BASE_URL . $m['thumbnail_url'] ?>" style="width:100%;height:100%;object-fit:cover;opacity:.7" alt="Video">
                                <?php endif; ?>
                                <i class="fas fa-play" style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);font-size:.6rem;color:white"></i>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td><span class="badge-glass badge-info"><?= htmlspecialchars($m['category'] ?? 'General') ?></span></td>
                    <td><span class="badge-glass badge-active"><?= ucfirst($m['media_type']) ?></span></td>
                    <td><div class="cell-primary" style="font-size:.8rem;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($m['caption'] ?? '—') ?></div></td>
                    <td><?= htmlspecialchars($m['academic_year'] ?? '—') ?></td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= $m['media_id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= $m['media_id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($gallery)): ?><tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--text-muted)">Gallery is empty.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-<?= $action === 'add' ? 'plus-circle' : 'pen-to-square' ?>" style="color:var(--accent-4)"></i>
            <?= $action === 'add' ? 'Add New Media Item' : 'Edit Media' ?>
        </h5>
        <a href="gallery.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <form action="gallery.php" method="POST" enctype="multipart/form-data" id="gallery-form">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="original_id" value="<?= $item['media_id'] ?>">
                <input type="hidden" name="edit_media" value="1">
                <input type="hidden" name="current_file_url" value="<?= htmlspecialchars($item['file_url'] ?? '') ?>">
                <input type="hidden" name="current_thumbnail_url" value="<?= htmlspecialchars($item['thumbnail_url'] ?? '') ?>">
            <?php else: ?>
                <input type="hidden" name="add_media" value="1">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Media Type</label>
                    <select name="media_type" id="media-type-select" class="form-select">
                        <option value="image" <?= (($item['media_type'] ?? 'image') == 'image') ? 'selected' : '' ?>>Photo (JPG/PNG/WEBP)</option>
                        <option value="video" <?= (($item['media_type'] ?? '') == 'video') ? 'selected' : '' ?>>Video (MP4 Only)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= (($item['category'] ?? '') == $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Academic Year</label>
                    <select name="academic_year" class="form-select" required>
                        <?php 
                        $current_selected_year = htmlspecialchars($item['academic_year'] ?? '');
                        // If no year is selected, default to current academic year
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
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Select Images / Videos <span style="color:var(--accent-6)">*</span></label>
                    <label for="bulk-media-input" id="bulk-dropzone" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.6rem;padding:2rem 1rem;border:2px dashed rgba(99,102,241,.45);border-radius:16px;background:rgba(99,102,241,.06);cursor:pointer;transition:.25s">
                        <i class="fas fa-images" style="font-size:2.2rem;color:#818cf8"></i>
                        <div style="font-weight:700;color:#fff"><?= $action === 'add' ? 'Click once to select MULTIPLE images or videos' : 'Click to replace media file' ?></div>
                        <div class="small text-muted">Supports JPG, PNG, WEBP, MP4, WEBM · Max 50MB per file · Drag &amp; drop supported</div>
                        <span id="selected-count-badge" class="badge-glass badge-active" style="display:none"></span>
                    </label>
                    <input type="file" id="bulk-media-input" class="d-none" name="file_urls[]" accept="image/*,video/mp4,video/webm" <?= $action === 'add' ? 'required multiple' : '' ?>>
                    <div id="bulk-preview-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(96px,1fr));gap:10px;margin-top:1rem"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Thumbnail (Optional for Videos)</label>
                    <input type="file" class="form-control" name="thumbnail_url" accept="image/*">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Caption</label>
                    <input type="text" class="form-control" name="caption" value="<?= htmlspecialchars($item['caption'] ?? '') ?>" placeholder="e.g. Annual Day Celebrations 2024">
                </div>
            </div>

            <?php if ($action === 'edit'): ?>
                <div class="mt-4 p-3 border border-glass rounded">
                    <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:.5rem">Current Media Content:</div>
                    <div style="display:flex;gap:1.5rem">
                        <?php if($item['file_url']): ?>
                            <div style="width:120px">
                                <div style="font-size:.65rem;font-weight:700;margin-bottom:.2rem">SOURCE</div>
                                <?php if($item['media_type'] == 'image'): ?>
                                    <img src="<?= BASE_URL . $item['file_url'] ?>" class="img-preview" alt="Source">
                                <?php else: ?>
                                    <div class="img-preview-placeholder"><i class="fas fa-video"></i></div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if($item['thumbnail_url']): ?>
                            <div style="width:120px">
                                <div style="font-size:.65rem;font-weight:700;margin-bottom:.2rem">THUMBNAIL</div>
                                <img src="<?= BASE_URL . $item['thumbnail_url'] ?>" class="img-preview" alt="Thumb">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div style="display:flex;justify-content:space-between;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="gallery.php" class="btn-glass"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" id="gallery-submit-btn" class="<?= $action === 'add' ? 'btn-success-glow' : 'btn-aurora' ?>">
                    <i class="fas fa-save"></i> <?= $action === 'add' ? 'Upload Item' : 'Update Item' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Hostinger-style Upload Progress Modal -->
<style>
.upload-modal-overlay {
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(8px);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.upload-modal-overlay.active {
    display: flex;
    opacity: 1;
}
.upload-modal-content {
    background: var(--bg-card, rgba(15, 23, 41, 0.95));
    border: 1px solid var(--border-glass, rgba(255,255,255,0.1));
    border-radius: 16px;
    padding: 2.5rem;
    width: 90%;
    max-width: 450px;
    color: var(--text-main, #fff);
    box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
    text-align: center;
    transform: translateY(20px) scale(0.95);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.upload-modal-overlay.active .upload-modal-content {
    transform: translateY(0) scale(1);
}
.upload-modal-title {
    font-size: 1.25rem;
    margin-bottom: 0.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}
.upload-modal-subtitle {
    font-size: 0.85rem;
    color: var(--text-muted, #94a3b8);
    margin-bottom: 1.5rem;
}
.upload-progress-wrapper {
    background: rgba(0,0,0,0.4);
    border-radius: 10px;
    height: 14px;
    overflow: hidden;
    margin-bottom: 1rem;
    border: 1px solid rgba(255,255,255,0.05);
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.3);
}
.upload-progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #3b82f6, #8b5cf6, #3b82f6);
    background-size: 200% 100%;
    width: 0%;
    transition: width 0.2s ease;
    border-radius: 10px;
    animation: gradientMove 2s linear infinite;
}
@keyframes gradientMove {
    0% { background-position: 100% 0; }
    100% { background-position: -100% 0; }
}
.upload-stats {
    display: flex;
    justify-content: space-between;
    font-size: 0.85rem;
    color: var(--text-muted, #94a3b8);
    font-family: monospace;
}
.upload-speed-badge {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
    padding: 0.4rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    border: 1px solid rgba(16, 185, 129, 0.2);
}
.uploading-icon-spin {
    animation: spin 1s linear infinite;
    color: #3b82f6;
}
@keyframes spin {
    100% { transform: rotate(360deg); }
}
</style>

<div class="upload-modal-overlay" id="uploadProgressModal">
    <div class="upload-modal-content">
        <div class="upload-modal-title">
            <i class="fas fa-cloud-upload-alt pb-1 uploading-icon-spin" style="animation: none;"></i>
            Uploading Media...
        </div>
        <div class="upload-modal-subtitle">Please do not close this window</div>
        
        <div class="upload-progress-wrapper">
            <div class="upload-progress-bar" id="uploadProgressBar"></div>
        </div>
        
        <div class="upload-stats">
            <span id="uploadSize">0.00 MB / 0.00 MB</span>
            <span id="uploadPercent" style="color: var(--text-main); font-weight: 600;">0%</span>
        </div>
        
        <div style="margin-top: 1.5rem;">
            <div class="upload-speed-badge">
                <i class="fas fa-tachometer-alt"></i>
                <span id="uploadSpeed">0 KB/s</span>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Live multi-image thumbnail preview & drag-drop
    const bulkInput = document.getElementById('bulk-media-input');
    const previewGrid = document.getElementById('bulk-preview-grid');
    const countBadge = document.getElementById('selected-count-badge');
    const dropzone = document.getElementById('bulk-dropzone');

    function renderPreviews(files) {
        if (!previewGrid) return;
        previewGrid.innerHTML = '';
        if (!files || !files.length) {
            if (countBadge) countBadge.style.display = 'none';
            return;
        }
        if (countBadge) {
            countBadge.textContent = files.length + ' file(s) selected — ready to upload';
            countBadge.style.display = 'inline-flex';
        }
        Array.from(files).slice(0, 30).forEach(file => {
            const tile = document.createElement('div');
            tile.style.cssText = 'position:relative;aspect-ratio:1;border-radius:12px;overflow:hidden;border:1px solid rgba(255,255,255,.12);background:#0f172a;display:flex;align-items:center;justify-content:center';
            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.style.cssText = 'width:100%;height:100%;object-fit:cover';
                tile.appendChild(img);
            } else {
                tile.innerHTML = '<i class="fas fa-film text-info fa-lg"></i>';
            }
            previewGrid.appendChild(tile);
        });
    }

    if (bulkInput) bulkInput.addEventListener('change', () => renderPreviews(bulkInput.files));
    if (dropzone && bulkInput) {
        ['dragover','dragenter'].forEach(ev => dropzone.addEventListener(ev, e => { e.preventDefault(); dropzone.style.borderColor = '#38bdf8'; dropzone.style.background = 'rgba(56,189,248,.12)'; }));
        ['dragleave','drop'].forEach(ev => dropzone.addEventListener(ev, e => { e.preventDefault(); dropzone.style.borderColor = 'rgba(99,102,241,.45)'; dropzone.style.background = 'rgba(99,102,241,.06)'; }));
        dropzone.addEventListener('drop', e => { bulkInput.files = e.dataTransfer.files; renderPreviews(bulkInput.files); });
    }

    const form = document.getElementById('gallery-form');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        // Only trigger for forms with files to upload
        let hasFiles = false;
        const fileInputs = form.querySelectorAll('input[type="file"]');
        fileInputs.forEach(input => {
            if (input.files.length > 0) hasFiles = true;
        });
        
        if (!hasFiles) return; // let normal submission happen if no files

        e.preventDefault();
        
        const modal = document.getElementById('uploadProgressModal');
        const progressBar = document.getElementById('uploadProgressBar');
        const percentText = document.getElementById('uploadPercent');
        const sizeText = document.getElementById('uploadSize');
        const speedText = document.getElementById('uploadSpeed');
        const icon = modal.querySelector('.fa-cloud-upload-alt');
        
        const formData = new FormData(form);
        
        modal.style.display = 'flex';
        // tiny delay to allow display flex to apply before opacity transition
        setTimeout(() => modal.classList.add('active'), 10);
        
        if (icon) icon.style.animation = 'spin 1.5s linear infinite';
        
        const xhr = new XMLHttpRequest();
        let startTime = Date.now();
        let lastLoaded = 0;
        let lastTime = startTime;
        
        xhr.upload.addEventListener('progress', function(event) {
            if (event.lengthComputable) {
                const percentComplete = (event.loaded / event.total) * 100;
                progressBar.style.width = percentComplete + '%';
                percentText.textContent = Math.floor(percentComplete) + '%';
                
                const loadedMB = (event.loaded / (1024 * 1024)).toFixed(2);
                const totalMB = (event.total / (1024 * 1024)).toFixed(2);
                sizeText.textContent = loadedMB + ' MB / ' + totalMB + ' MB';
                
                const currentTime = Date.now();
                const timeDiff = (currentTime - lastTime) / 1000;
                
                if (timeDiff > 0.3) {
                    const loadedDiff = event.loaded - lastLoaded;
                    const speedBps = loadedDiff / timeDiff;
                    
                    let speedDisplay = '';
                    if (speedBps > 1024 * 1024) {
                        speedDisplay = (speedBps / (1024 * 1024)).toFixed(2) + ' MB/s';
                    } else if (speedBps > 1024) {
                        speedDisplay = (speedBps / 1024).toFixed(2) + ' KB/s';
                    } else {
                        speedDisplay = Math.round(speedBps) + ' B/s';
                    }
                    speedText.textContent = speedDisplay;
                    
                    lastLoaded = event.loaded;
                    lastTime = currentTime;
                }
            }
        });
        
        xhr.addEventListener('load', function() {
            if (xhr.status >= 200 && xhr.status < 300) {
                document.open();
                document.write(xhr.responseText);
                document.close();
            } else {
                alert('Upload failed with status: ' + xhr.status);
                modal.classList.remove('active');
                setTimeout(() => modal.style.display = 'none', 300);
            }
        });
        
        xhr.addEventListener('error', function() {
            alert('A network error occurred during the upload.');
            modal.classList.remove('active');
            setTimeout(() => modal.style.display = 'none', 300);
        });
        
        xhr.open('POST', window.location.href, true);
        xhr.send(formData);
    });
});
</script>

<?php require_once 'layout/footer.php'; ?>