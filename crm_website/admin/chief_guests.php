<?php
// public_html/admin/chief_guests.php
// DB Table: chief_guests
// Columns: guest_id (PK, AI), name, role, company, company_logo_url, guest_img_url,
//          location, is_alumni, alumni_batch, activity_id (FK), academic_year
require_once 'layout/header.php';

$page_title = 'Chief Guests Management';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$guest      = [];

$upload_dir = dirname(__DIR__) . '/uploads/guests/';
$upload_rel = 'uploads/guests/';

// Pre-load activities for dropdown
try {
    $activities = $pdo->query("SELECT activity_id, title, academic_year FROM activities ORDER BY academic_year DESC, title ASC")->fetchAll();
} catch (PDOException $e) { $activities = []; }

// ── Handle POST ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_guest']) || isset($_POST['edit_guest']))) {
    $is_edit     = isset($_POST['edit_guest']);
    $original_id = $_POST['original_id'] ?? null;

    $name             = trim($_POST['name']);
    $role             = trim($_POST['role']);
    $company          = trim($_POST['company']);
    $location         = trim($_POST['location']);
    $is_alumni        = isset($_POST['is_alumni']) ? 1 : 0;
    $alumni_batch     = trim($_POST['alumni_batch']);
    $activity_id      = !empty($_POST['activity_id']) ? (int)$_POST['activity_id'] : null;
    $academic_year    = trim($_POST['academic_year']);

    $current_guest_img   = $_POST['current_guest_img_url']   ?? null;
    $current_company_logo = $_POST['current_company_logo_url'] ?? null;
    $guest_img_url       = $current_guest_img;
    $company_logo_url    = $current_company_logo;

    try {
        // Guest image upload
        if (isset($_FILES['guest_img_url']) && $_FILES['guest_img_url']['error'] == UPLOAD_ERR_OK) {
            $new = uploadFile($_FILES['guest_img_url'], $upload_dir, $upload_rel,
                              ['image/jpeg','image/png','image/webp'], 5 * 1024 * 1024);
            if ($new) {
                if ($is_edit && $current_guest_img) deleteFile($current_guest_img, dirname(__DIR__) . '/');
                $guest_img_url = $new;
            } else { $message .= "<div class='alert alert-warning'>Guest image upload failed.</div>"; }
        }

        // Company logo upload
        if (isset($_FILES['company_logo_url']) && $_FILES['company_logo_url']['error'] == UPLOAD_ERR_OK) {
            $new = uploadFile($_FILES['company_logo_url'], $upload_dir, $upload_rel,
                              ['image/jpeg','image/png','image/webp', 'image/svg+xml'], 3 * 1024 * 1024);
            if ($new) {
                if ($is_edit && $current_company_logo) deleteFile($current_company_logo, dirname(__DIR__) . '/');
                $company_logo_url = $new;
            } else { $message .= "<div class='alert alert-warning'>Company logo upload failed.</div>"; }
        }

        if ($is_edit && $original_id) {
            $sql    = "UPDATE chief_guests SET name=?, role=?, company=?, company_logo_url=?, guest_img_url=?, location=?, is_alumni=?, alumni_batch=?, activity_id=?, academic_year=? WHERE guest_id=?";
            $params = [$name, $role, $company, $company_logo_url, $guest_img_url, $location, $is_alumni, $alumni_batch, $activity_id, $academic_year, $original_id];
        } else {
            $sql    = "INSERT INTO chief_guests (name, role, company, company_logo_url, guest_img_url, location, is_alumni, alumni_batch, activity_id, academic_year) VALUES (?,?,?,?,?,?,?,?,?,?)";
            $params = [$name, $role, $company, $company_logo_url, $guest_img_url, $location, $is_alumni, $alumni_batch, $activity_id, $academic_year];
        }

        if (pdoExecute($pdo, $sql, $params)) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Chief Guest record saved!</div>";
            $action  = 'view';
        } else { throw new Exception("Database operation failed."); }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
        $action  = $is_edit ? 'edit' : 'add';
        $guest   = $_POST;
    }
}

// ── Handle DELETE ───────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    try {
        $stmt = pdoExecute($pdo, "SELECT guest_img_url, company_logo_url FROM chief_guests WHERE guest_id = ?", [$record_id]);
        $old  = $stmt ? $stmt->fetch() : null;
        if (pdoExecute($pdo, "DELETE FROM chief_guests WHERE guest_id = ?", [$record_id])) {
            if (!empty($old['guest_img_url']))     deleteFile($old['guest_img_url'], dirname(__DIR__) . '/');
            if (!empty($old['company_logo_url']))  deleteFile($old['company_logo_url'], dirname(__DIR__) . '/');
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Guest record deleted.</div>";
        }
    } catch (Exception $e) { $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>"; }
    $action = 'view';
}

// ── Load Edit ───────────────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt  = pdoExecute($pdo, "SELECT * FROM chief_guests WHERE guest_id = ?", [$record_id]);
    $guest = $stmt ? $stmt->fetch() : null;
    if (!$guest) $action = 'view';
}

// ── Load All ────────────────────────────────────────────────────
if ($action === 'view') {
    $sql = "SELECT cg.*, a.title as activity_title
            FROM chief_guests cg
            LEFT JOIN activities a ON cg.activity_id = a.activity_id
            ORDER BY cg.academic_year DESC, cg.name ASC";
    $guests = $pdo->query($sql)->fetchAll();
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-aurora"><i class="fas fa-user-tie"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Manage chief guest profiles and their event associations</p>
    </div>
    <?php if ($action === 'view'): ?>
    <a href="?action=add" class="btn-aurora" id="add-guest-btn"><i class="fas fa-plus"></i> New Chief Guest</a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-list" style="color:var(--accent-1)"></i> All Chief Guests (<?= count($guests ?? []) ?>)</h5>
        <div class="search-bar"><i class="fas fa-search"></i><input type="text" id="table-search" placeholder="Search guests…"></div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="guests-table">
            <thead><tr><th>Photo</th><th>Guest Details</th><th>Company</th><th>Activity</th><th>Academic Year</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($guests ?? [] as $g): ?>
                <tr>
                    <td>
                        <?php if (!empty($g['guest_img_url'])): ?>
                            <img src="<?= BASE_URL . htmlspecialchars($g['guest_img_url']) ?>" class="table-avatar" alt="Photo">
                        <?php else: ?>
                            <div class="table-avatar-placeholder"><i class="fas fa-user" style="font-size:.75rem"></i></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="cell-primary"><?= htmlspecialchars($g['name']) ?></div>
                        <div class="cell-muted"><?= htmlspecialchars($g['role'] ?? '—') ?></div>
                        <?php if($g['is_alumni']): ?>
                            <span class="badge-glass badge-purple" style="font-size:.65rem;padding:.1rem .3rem">ALUMNI (Batch <?= htmlspecialchars($g['alumni_batch']) ?>)</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:.5rem">
                            <?php if(!empty($g['company_logo_url'])): ?>
                                <img src="<?= BASE_URL . htmlspecialchars($g['company_logo_url']) ?>" style="height:20px;max-width:40px;object-fit:contain">
                            <?php endif; ?>
                            <div style="font-size:.85rem;font-weight:500;color:var(--text-secondary)"><?= htmlspecialchars($g['company'] ?? '—') ?></div>
                        </div>
                    </td>
                    <td><div class="cell-primary" style="font-size:.8rem"><?= htmlspecialchars($g['activity_title'] ?? '—') ?></div></td>
                    <td><span class="badge-glass badge-info"><?= htmlspecialchars($g['academic_year'] ?? '—') ?></span></td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= $g['guest_id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= $g['guest_id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($guests)): ?><tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--text-muted)">No guest records found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-<?= $action === 'add' ? 'plus-circle' : 'pen-to-square' ?>" style="color:var(--accent-1)"></i>
            <?= $action === 'add' ? 'Add New Chief Guest' : 'Edit Chief Guest' ?>
        </h5>
        <a href="chief_guests.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <form action="chief_guests.php" method="POST" enctype="multipart/form-data" id="guest-form">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="original_id" value="<?= $guest['guest_id'] ?>">
                <input type="hidden" name="edit_guest" value="1">
                <input type="hidden" name="current_guest_img_url" value="<?= htmlspecialchars($guest['guest_img_url'] ?? '') ?>">
                <input type="hidden" name="current_company_logo_url" value="<?= htmlspecialchars($guest['company_logo_url'] ?? '') ?>">
            <?php else: ?>
                <input type="hidden" name="add_guest" value="1">
            <?php endif; ?>

            <div class="form-section-title">Personal Information</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name <span style="color:var(--accent-6)">*</span></label>
                    <input type="text" class="form-control" name="name" id="guest-name" value="<?= htmlspecialchars($guest['name'] ?? '') ?>" required placeholder="e.g. Dr. John Carter">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Role/Designation</label>
                    <input type="text" class="form-control" name="role" id="guest-role" value="<?= htmlspecialchars($guest['role'] ?? '') ?>" placeholder="e.g. Senior Software Specialist">
                </div>
                <div class="col-md-4">
                    <div class="form-check form-switch" style="margin-top:2.2rem">
                        <input class="form-check-input" type="checkbox" name="is_alumni" id="is-alumni" value="1" <?= !empty($guest['is_alumni']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is-alumni">Is Alumni?</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Alumni Batch (if any)</label>
                    <input type="text" class="form-control" name="alumni_batch" id="alumni-batch" value="<?= htmlspecialchars($guest['alumni_batch'] ?? '') ?>" placeholder="e.g. 2010-2014">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Guest Location</label>
                    <input type="text" class="form-control" name="location" id="guest-location" value="<?= htmlspecialchars($guest['location'] ?? '') ?>" placeholder="e.g. Bangalore, KA">
                </div>
            </div>

            <div class="form-section-title">Professional & Event Info</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Company/Organization <span style="color:var(--accent-6)">*</span></label>
                    <input type="text" class="form-control" name="company" id="guest-company" value="<?= htmlspecialchars($guest['company'] ?? '') ?>" required placeholder="e.g. Google India">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Linked Activity/Event</label>
                    <select name="activity_id" class="form-select">
                        <option value="">— Choose Activity —</option>
                        <?php foreach($activities as $act): ?>
                            <option value="<?= $act['activity_id'] ?>" <?= (($guest['activity_id'] ?? '') == $act['activity_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($act['title']) ?> (<?= $act['academic_year'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Academic Year</label>
                    <select name="academic_year" class="form-select" required>
                        <?php 
                        $current_selected_year = htmlspecialchars($guest['academic_year'] ?? '');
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
                    </select>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Guest Photo</label>
                    <input type="file" class="form-control" name="guest_img_url" accept="image/*">
                    <?php if ($action === 'edit' && !empty($guest['guest_img_url'])): ?>
                        <div class="img-preview-wrap"><img src="<?= BASE_URL . $guest['guest_img_url'] ?>" class="img-preview" alt="Current Photo"></div>
                    <?php endif; ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Company Logo</label>
                    <input type="file" class="form-control" name="company_logo_url" accept="image/*">
                    <?php if ($action === 'edit' && !empty($guest['company_logo_url'])): ?>
                        <div class="img-preview-wrap"><img src="<?= BASE_URL . $guest['company_logo_url'] ?>" class="img-preview" alt="Current Logo"></div>
                    <?php endif; ?>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="chief_guests.php" class="btn-glass"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" id="guest-submit-btn" class="<?= $action === 'add' ? 'btn-success-glow' : 'btn-aurora' ?>">
                    <i class="fas fa-save"></i> <?= $action === 'add' ? 'Save Guest Profile' : 'Update Profile' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'layout/footer.php'; ?>