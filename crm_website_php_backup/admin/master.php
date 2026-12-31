<?php
// public_html/admin/master.php
// DB Table: master
// Columns: asso_id (PK, AI), name, regno, batch, email, user_type ENUM('Student','Faculty','Alumni'),
//          designation, qualification, img_url, created_at
require_once 'layout/header.php';

$page_title = 'Master Members Management';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$member     = [];

// Upload paths defined dynamically below
// $upload_dir          = dirname(__DIR__) . '/uploads/master/';
// $relative_upload_dir = 'uploads/master/';

// ── Handle POST (Add / Edit) ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_member']) || isset($_POST['edit_member']))) {
    $is_edit        = isset($_POST['edit_member']);
    $original_id    = $_POST['original_id'] ?? null;

    $name           = trim($_POST['name']);
    $regno          = trim($_POST['regno']);
    $batch          = trim($_POST['batch']);
    $email          = trim($_POST['email']);
    $user_type      = $_POST['user_type']      ?? 'Student';
    $designation    = trim($_POST['designation']);
    $qualification  = trim($_POST['qualification']);
    $current_img    = $_POST['current_img_url'] ?? null;
    $img_url        = $current_img;
    
    $academic_year_post = trim($_POST['academic_year'] ?? '');
    $year_folder = empty($academic_year_post) ? date('Y') . '-' . (date('Y')+1) : $academic_year_post;
    $upload_dir = dirname(__DIR__) . '/uploads/' . $year_folder . '/master/';
    $relative_upload_dir = 'uploads/' . $year_folder . '/master/';

    try {
        // File upload
        if (isset($_FILES['img_url']) && $_FILES['img_url']['error'] == UPLOAD_ERR_OK) {
            $new_file = uploadFile($_FILES['img_url'], $upload_dir, $relative_upload_dir,
                                   ['image/jpeg', 'image/png', 'image/webp'], 5 * 1024 * 1024);
            if ($new_file) {
                if ($is_edit && $current_img) deleteFile($current_img, dirname(__DIR__) . '/');
                $img_url = $new_file;
            } else {
                $message .= "<div class='alert alert-warning'>Image upload failed. Keeping existing image.</div>";
            }
        }

        // Generate custom asso_id
        $asso_id = $original_id; // Default for edit
        
        if ($user_type === 'Student' && !empty($batch) && !empty($regno)) {
            $batch_parts = explode('-', $batch);
            $start_year = trim($batch_parts[0]);
            $start_year_short = substr($start_year, -2);
            $regno_short = substr($regno, -4);
            
            if (strlen($start_year_short) > 0 && strlen($regno_short) > 0) {
                $asso_id = "ASCA_{$start_year_short}_{$regno_short}";
            }
        }
        
        if (!$is_edit && (!$asso_id || $asso_id === $original_id)) {
            // Fallback for Faculty/Alumni or missing student data during insert
            $prefix = strtoupper(substr($user_type, 0, 3));
            $asso_id = 'ASCA_' . $prefix . '_' . rand(10000, 99999);
        }

        // Optional Student/Staff App Login credentials
        $app_password = $_POST['app_password'] ?? '';
        $is_login_enabled = isset($_POST['is_login_enabled']) ? 1 : 0;

        if ($is_edit && $original_id) {
            if (strlen($app_password) >= 6) {
                $pw_hash = password_hash($app_password, PASSWORD_DEFAULT);
                $sql    = "UPDATE master SET asso_id=?, name=?, regno=?, batch=?, email=?, user_type=?, designation=?, qualification=?, img_url=?, password_hash=?, is_login_enabled=? WHERE asso_id=?";
                $params = [$asso_id, $name, $regno, $batch, $email, $user_type, $designation, $qualification, $img_url, $pw_hash, $is_login_enabled, $original_id];
            } else {
                $sql    = "UPDATE master SET asso_id=?, name=?, regno=?, batch=?, email=?, user_type=?, designation=?, qualification=?, img_url=?, is_login_enabled=? WHERE asso_id=?";
                $params = [$asso_id, $name, $regno, $batch, $email, $user_type, $designation, $qualification, $img_url, $is_login_enabled, $original_id];
            }
        } else {
            $pw_hash = strlen($app_password) >= 6 ? password_hash($app_password, PASSWORD_DEFAULT) : null;
            $sql    = "INSERT INTO master (asso_id, name, regno, batch, email, user_type, designation, qualification, img_url, password_hash, is_login_enabled) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $params = [$asso_id, $name, $regno, $batch, $email, $user_type, $designation, $qualification, $img_url, $pw_hash, $is_login_enabled];
        }

        if (pdoExecute($pdo, $sql, $params)) {
            invalidateCatalystCache(['home:', 'committees:', 'mentors:', 'placements:', 'testimonials:']);
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Member saved (ID: <strong>" . htmlspecialchars($asso_id) . "</strong>) &amp; synced!</div>";
            $action  = 'view';
        } else {
            throw new Exception("Database operation failed. Possible duplicate email or Reg. No.");
        }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'><i class='fas fa-exclamation-circle'></i> Error: " . htmlspecialchars($e->getMessage()) . "</div>";
        $action  = $is_edit ? 'edit' : 'add';
        $member  = $_POST;
    }
}

// ── Handle DELETE ──────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    try {
        $stmt    = pdoExecute($pdo, "SELECT img_url FROM master WHERE asso_id = ?", [$record_id]);
        $old_img = $stmt ? $stmt->fetchColumn() : null;
        if (pdoExecute($pdo, "DELETE FROM master WHERE asso_id = ?", [$record_id])) {
            if ($old_img) deleteFile($old_img, dirname(__DIR__) . '/');
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Member deleted successfully.</div>";
        }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'><i class='fas fa-exclamation-circle'></i> " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    $action = 'view';
}

// ── Load Edit Record ───────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt   = pdoExecute($pdo, "SELECT * FROM master WHERE asso_id = ?", [$record_id]);
    $member = $stmt ? $stmt->fetch() : null;
    if (!$member) $action = 'view';
}

// ── Load All Records ───────────────────────────────────────────
if ($action === 'view') {
    $members = $pdo->query("SELECT * FROM master ORDER BY batch DESC, name ASC")->fetchAll();
}
?>

<!-- Page Header -->
<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-aurora"><i class="fas fa-users"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Manage Students, Faculty &amp; Alumni in the master registry</p>
    </div>
    <?php if ($action === 'view'): ?>
    <a href="?action=add" class="btn-aurora" id="add-member-btn">
        <i class="fas fa-plus"></i> Add Member
    </a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<!-- ── LIST VIEW ────────────────────────────────────────────── -->
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-list" style="color:var(--accent-1)"></i> All Members (<?= count($members ?? []) ?>)</h5>
        <div style="display:flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
            <select id="filter-batch" class="form-select form-select-sm" style="width: auto; background-color: rgba(255,255,255,0.05); color: #fff; border: 1px solid var(--border-glass);">
                <option value="">All Batches</option>
                <?php 
                $unique_batches = array_filter(array_unique(array_column($members ?? [], 'batch')));
                rsort($unique_batches);
                foreach($unique_batches as $b): ?>
                    <option value="<?= htmlspecialchars($b) ?>"><?= htmlspecialchars($b) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" id="table-search" placeholder="Search members…">
            </div>
        </div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="master-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Reg. No.</th>
                    <th>Batch</th>
                    <th>Type</th>
                    <th>Designation</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($members ?? [] as $m): ?>
                <tr>
                    <td>
                        <?php if (!empty($m['img_url'])): ?>
                            <img src="<?= BASE_URL . htmlspecialchars($m['img_url']) ?>" alt="<?= htmlspecialchars($m['name']) ?>" class="table-avatar">
                        <?php else: ?>
                            <div class="table-avatar-placeholder"><?= strtoupper(substr($m['name'], 0, 1)) ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="cell-primary"><?= htmlspecialchars($m['name']) ?></div>
                        <div class="cell-muted">#<?= $m['asso_id'] ?></div>
                    </td>
                    <td><span class="cell-primary"><?= htmlspecialchars($m['regno'] ?? '—') ?></span></td>
                    <td><span class="badge-glass badge-neutral"><?= htmlspecialchars($m['batch'] ?? '—') ?></span></td>
                    <td>
                        <?php
                        $type_class = match($m['user_type'] ?? 'Student') {
                            'Faculty'  => 'badge-info',
                            'Alumni'   => 'badge-purple',
                            default    => 'badge-active',
                        };
                        ?>
                        <span class="badge-glass <?= $type_class ?>"><?= htmlspecialchars($m['user_type'] ?? 'Student') ?></span>
                    </td>
                    <td><?= htmlspecialchars($m['designation'] ?? '—') ?></td>
                    <td style="font-size:.8rem"><?= htmlspecialchars($m['email'] ?? '—') ?></td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= $m['asso_id'] ?>" class="btn-icon btn-icon-edit" title="Edit Member"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= $m['asso_id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete Member"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($members)): ?>
                <tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--text-muted)"><i class="fas fa-users" style="font-size:2rem;opacity:.2;display:block;margin-bottom:.5rem"></i>No members found. Add your first one!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<!-- ── ADD / EDIT FORM ───────────────────────────────────────── -->
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title">
            <i class="fas <?= $action === 'add' ? 'fa-user-plus' : 'fa-pen-to-square' ?>" style="color:var(--accent-1)"></i>
            <?= $action === 'add' ? 'Add New Member' : 'Edit: ' . htmlspecialchars($member['name'] ?? '') ?>
        </h5>
        <a href="master.php" class="btn-glass" id="back-to-list-btn"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <form action="master.php" method="POST" enctype="multipart/form-data" id="member-form">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="original_id" value="<?= htmlspecialchars($member['asso_id']) ?>">
                <input type="hidden" name="edit_member" value="1">
                <input type="hidden" name="current_img_url" value="<?= htmlspecialchars($member['img_url'] ?? '') ?>">
            <?php else: ?>
                <input type="hidden" name="add_member" value="1">
            <?php endif; ?>

            <div class="form-section-title">Personal Information</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name <span style="color:var(--accent-6)">*</span></label>
                    <input type="text" class="form-control" name="name" id="member-name" value="<?= htmlspecialchars($member['name'] ?? '') ?>" required placeholder="e.g. Ajay Kumar">
                </div>
                <div class="col-md-6">
                    <label class="form-label">User Type</label>
                    <select name="user_type" id="user-type-select" class="form-select">
                        <option value="Student"  <?= ($member['user_type'] ?? 'Student') === 'Student'  ? 'selected' : '' ?>>Student</option>
                        <option value="Faculty"  <?= ($member['user_type'] ?? '') === 'Faculty'  ? 'selected' : '' ?>>Faculty</option>
                        <option value="Alumni"   <?= ($member['user_type'] ?? '') === 'Alumni'   ? 'selected' : '' ?>>Alumni</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Registration No.</label>
                    <input type="text" class="form-control" name="regno" id="member-regno" value="<?= htmlspecialchars($member['regno'] ?? '') ?>" placeholder="e.g. 2021CS001">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Batch</label>
                    <select name="batch" id="member-batch" class="form-select">
                        <option value="">— Select Batch —</option>
                        <?php
                        $batch_years = [
                            '2020-2024','2021-2025','2022-2026',
                            '2023-2026','2023-2027','2024-2027',
                            '2024-2028','2025-2028','2025-2029','2026-2030'
                        ];
                        $current_batch = $member['batch'] ?? '';
                        foreach ($batch_years as $by) {
                            $sel = ($current_batch === $by) ? 'selected' : '';
                            echo "<option value=\"$by\" $sel>$by</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-4" id="asso-id-container">
                    <label class="form-label">Association ID</label>
                    <input type="text" class="form-control" id="member-asso-id-display" value="<?= htmlspecialchars($member['asso_id'] ?? '') ?>" readonly style="background-color: rgba(255,255,255,0.05); color: var(--accent-3); font-weight: bold;" placeholder="Auto-generated">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" id="member-email" value="<?= htmlspecialchars($member['email'] ?? '') ?>" placeholder="email@example.com">
                </div>
            </div>

            <div class="form-section-title">Professional Details</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Designation / Role</label>
                    <input type="text" class="form-control" name="designation" id="member-designation" value="<?= htmlspecialchars($member['designation'] ?? '') ?>" placeholder="e.g. Software Engineer">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Qualification</label>
                    <input type="text" class="form-control" name="qualification" id="member-qualification" value="<?= htmlspecialchars($member['qualification'] ?? '') ?>" placeholder="e.g. B.E Computer Science">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Folder Year <span style="color:var(--text-muted);font-size:.65rem">(Uploads)</span></label>
                    <select name="academic_year" class="form-select">
                        <?php 
                        preg_match('/uploads\/(\d{4}-\d{4})\//', $member['img_url'] ?? '', $m);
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
            </div>

            <div class="form-section-title">Profile Photo</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Upload Photo (JPG/PNG/WEBP · max 5MB)</label>
                    <input type="file" class="form-control" name="img_url" id="member-photo" accept="image/*">
                    <?php if ($action === 'edit' && !empty($member['img_url'])): ?>
                    <div class="img-preview-wrap">
                        <img src="<?= BASE_URL . htmlspecialchars($member['img_url']) ?>" alt="Current" class="img-preview">
                        <span class="img-preview-filename">Current: <?= basename($member['img_url']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3" style="background:rgba(99,102,241,.08);border:1px solid rgba(99,102,241,.25)">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label mb-0"><i class="fas fa-key text-info me-1"></i> Mobile App Login Access</label>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="is_login_enabled" id="loginEnabled" <?= !empty($member['is_login_enabled']) ? 'checked' : '' ?>>
                                <label class="form-check-label small text-light" for="loginEnabled">Enable Login</label>
                            </div>
                        </div>
                        <input type="password" class="form-control" name="app_password" minlength="6" placeholder="<?= $action === 'edit' ? 'Leave blank to keep existing password (min 6 chars)' : 'Set initial password (min 6 chars)' ?>">
                        <small class="text-muted d-block mt-1">Used for Student / Staff login inside the ASCA Mobile App using their <strong>ASCA ID</strong>.</small>
                    </div>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="master.php" class="btn-glass"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" id="member-submit-btn"
                    class="<?= $action === 'add' ? 'btn-success-glow' : 'btn-aurora' ?>">
                    <i class="fas fa-save"></i>
                    <?= $action === 'add' ? 'Add Member' : 'Update Member' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const userTypeSelect = document.getElementById("user-type-select");
    const regnoContainer = document.getElementById("member-regno") ? document.getElementById("member-regno").closest(".col-md-4") : null;
    const batchContainer = document.getElementById("member-batch") ? document.getElementById("member-batch").closest(".col-md-4") : null;
    const assoIdContainer = document.getElementById("asso-id-container");

    const regnoInput = document.getElementById("member-regno");
    const batchInput = document.getElementById("member-batch");
    const assoIdDisplay = document.getElementById("member-asso-id-display");

    function generateAssoId() {
        if (!userTypeSelect) return;
        
        // Only run auto-generation for Students
        if (userTypeSelect.value === "Student") {
            const regno = regnoInput ? regnoInput.value.trim() : "";
            const batch = batchInput ? batchInput.value.trim() : "";
            
            if (regno.length >= 4 && batch.length >= 4) {
                const batchParts = batch.split('-');
                if (batchParts.length > 0) {
                    const startYear = batchParts[0].trim();
                    const startYearShort = startYear.slice(-2);
                    const regnoShort = regno.slice(-4);
                    
                    if (startYearShort && regnoShort) {
                        assoIdDisplay.value = `ASCA_${startYearShort}_${regnoShort}`;
                    }
                }
            } else if (!assoIdDisplay.defaultValue) {
                assoIdDisplay.value = ""; 
            }
        }
    }

    function toggleFields() {
        if (!userTypeSelect || !regnoContainer || !batchContainer) return;
        if (userTypeSelect.value === "Faculty") {
            regnoContainer.style.display = "none";
            batchContainer.style.display = "none";
            if(assoIdContainer) assoIdContainer.style.display = "none";
        } else {
            regnoContainer.style.display = "block";
            batchContainer.style.display = "block";
            if(assoIdContainer) assoIdContainer.style.display = "block";
            generateAssoId(); // update if switched back
        }
    }
    
    if(userTypeSelect) {
        userTypeSelect.addEventListener("change", toggleFields);
        toggleFields();
    }
    
    if (regnoInput) regnoInput.addEventListener("input", generateAssoId);
    if (batchInput) batchInput.addEventListener("change", generateAssoId);

    // Initial check
    if (assoIdDisplay && !assoIdDisplay.value) {
        generateAssoId();
    }

    // Filter logic
    const batchFilter = document.getElementById("filter-batch");
    const searchInput = document.getElementById("table-search");
    const rows = document.querySelectorAll("#master-table tbody tr");

    function applyFilters() {
        if (!rows) return;
        const bVal = batchFilter ? batchFilter.value.toLowerCase() : "";
        const sVal = searchInput ? searchInput.value.toLowerCase() : "";
        
        rows.forEach(row => {
             let batchText = "";
             if(row.cells[3]) {
                 batchText = row.cells[3].textContent.toLowerCase();
             }
             const rowText = row.textContent.toLowerCase();
             const matchBatch = bVal === "" || batchText.includes(bVal);
             const matchSearch = sVal === "" || rowText.includes(sVal);
             row.style.display = (matchBatch && matchSearch) ? "" : "none";
        });
    }
    if(batchFilter) batchFilter.addEventListener("change", applyFilters);
    if(searchInput) searchInput.addEventListener("input", applyFilters);
});
</script>

<?php require_once 'layout/footer.php'; ?>