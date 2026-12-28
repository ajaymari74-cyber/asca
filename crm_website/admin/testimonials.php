<?php
// public_html/admin/testimonials.php
// DB Table: testimonials
// Columns: testimonial_id (PK, AI), asso_id (FK), quote, is_featured
require_once 'layout/header.php';

$page_title = 'Member Testimonials';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$testimonial = [];

// Pre-load data for dropdown
try {
    $master_members = $pdo->query("SELECT asso_id, name, batch, user_type FROM master ORDER BY name ASC")->fetchAll();
} catch (PDOException $e) { $master_members = []; }

// ── Handle POST ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_testimonial']) || isset($_POST['edit_testimonial']))) {
    $is_edit     = isset($_POST['edit_testimonial']);
    $original_id = $_POST['original_id'] ?? null;

    $asso_id     = trim($_POST['asso_id']);   // VARCHAR e.g. ASTRA_23_1005
    $quote       = trim($_POST['quote']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    try {
        if ($is_edit && $original_id) {
            $sql    = "UPDATE testimonials SET asso_id=?, quote=?, is_featured=? WHERE testimonial_id=?";
            $params = [$asso_id, $quote, $is_featured, $original_id];
        } else {
            $sql    = "INSERT INTO testimonials (asso_id, quote, is_featured) VALUES (?, ?, ?)";
            $params = [$asso_id, $quote, $is_featured];
        }

        if (pdoExecute($pdo, $sql, $params)) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Testimonial saved!</div>";
            $action  = 'view';
        } else { throw new Exception("Database operation failed."); }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
        $action  = $is_edit ? 'edit' : 'add';
        $testimonial = $_POST;
    }
}

// ── Handle DELETE ───────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    try {
        if (pdoExecute($pdo, "DELETE FROM testimonials WHERE testimonial_id = ?", [$record_id])) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Testimonial deleted.</div>";
        }
    } catch (Exception $e) { $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>"; }
    $action = 'view';
}

// ── Quick Featured Toggle ──────────────────────────────────────
if ($action === 'toggle' && $record_id) {
    try {
        pdoExecute($pdo, "UPDATE testimonials SET is_featured = 1 - is_featured WHERE testimonial_id = ?", [$record_id]);
    } catch (Exception $e) { }
    $action = 'view';
}

// ── Load Edit ───────────────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt = pdoExecute($pdo, "SELECT * FROM testimonials WHERE testimonial_id = ?", [$record_id]);
    $testimonial = $stmt ? $stmt->fetch() : null;
    if (!$testimonial) $action = 'view';
}

// ── Load All ────────────────────────────────────────────────────
if ($action === 'view') {
    $sql = "SELECT t.*, m.name as member_name, m.batch, m.img_url, m.user_type, m.designation
            FROM testimonials t
            INNER JOIN master m ON t.asso_id = m.asso_id
            ORDER BY t.is_featured DESC, t.testimonial_id DESC";
    $testimonials = $pdo->query($sql)->fetchAll();
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-pink"><i class="fas fa-quote-right"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Manage member feedback and success quotes for the homepage</p>
    </div>
    <?php if ($action === 'view'): ?>
    <a href="?action=add" class="btn-aurora" id="add-testimonial-btn"><i class="fas fa-plus"></i> New Testimonial</a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-list" style="color:var(--accent-4)"></i> Testimonials (<?= count($testimonials ?? []) ?>)</h5>
        <div class="search-bar"><i class="fas fa-search"></i><input type="text" id="table-search" placeholder="Search…"></div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="testimonials-table">
            <thead><tr><th>Member</th><th>Quote Preview</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($testimonials ?? [] as $t): ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:.6rem">
                            <?php if (!empty($t['img_url'])): ?>
                                <img src="<?= BASE_URL . htmlspecialchars($t['img_url']) ?>" class="table-avatar" alt="Photo">
                            <?php else: ?>
                                <div class="table-avatar-placeholder"><?= strtoupper(substr($t['member_name'], 0, 1)) ?></div>
                            <?php endif; ?>
                            <div>
                                <div class="cell-primary"><?= htmlspecialchars($t['member_name']) ?></div>
                                <div class="cell-muted"><?= htmlspecialchars($t['designation'] ?? 'Student') ?> · <?= $t['batch'] ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="max-width:350px;font-size:.82rem;color:var(--text-secondary);font-style:italic;line-height:1.4">
                            "<?= htmlspecialchars(substr($t['quote'], 0, 100)) ?><?= strlen($t['quote']) > 100 ? '…' : '' ?>"
                        </div>
                    </td>
                    <td>
                        <a href="?action=toggle&id=<?= $t['testimonial_id'] ?>" class="badge-glass <?= $t['is_featured'] ? 'badge-active' : 'badge-neutral' ?>" style="text-decoration:none;cursor:pointer">
                            <?= $t['is_featured'] ? '<i class="fas fa-star me-1"></i> Featured' : 'Not Featured' ?>
                        </a>
                    </td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= $t['testimonial_id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= $t['testimonial_id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($testimonials)): ?><tr><td colspan="4" style="text-align:center;padding:2rem;color:var(--text-muted)">No testimonials yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-<?= $action === 'add' ? 'plus-circle' : 'pen-to-square' ?>" style="color:var(--accent-4)"></i>
            <?= $action === 'add' ? 'Add New Testimonial' : 'Edit Testimonial' ?>
        </h5>
        <a href="testimonials.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <form action="testimonials.php" method="POST" id="testimonial-form">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="original_id" value="<?= $testimonial['testimonial_id'] ?>">
                <input type="hidden" name="edit_testimonial" value="1">
            <?php else: ?>
                <input type="hidden" name="add_testimonial" value="1">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Select Member <span style="color:var(--accent-6)">*</span></label>
                    <select name="asso_id" id="testimonial-asso" class="form-select" required>
                        <option value="">— Select Member —</option>
                        <?php foreach($master_members as $m): ?>
                            <option value="<?= $m['asso_id'] ?>" <?= (($testimonial['asso_id'] ?? '') == $m['asso_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['name']) ?> (<?= $m['user_type'] ?> · <?= $m['batch'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="form-text text-muted">Testimonials are linked to Master members to display their photo and designation automatically.</small>
                </div>
                <div class="col-md-4">
                    <div class="form-check form-switch" style="margin-top:2.2rem">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="is-featured" value="1" <?= !empty($testimonial['is_featured']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is-featured">Featured on Homepage?</label>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Testimonial Quote <span style="color:var(--accent-6)">*</span></label>
                    <textarea class="form-control" name="quote" id="testimonial-quote" rows="6" required placeholder="Paste the member's feedback or success quote here…"><?= htmlspecialchars($testimonial['quote'] ?? '') ?></textarea>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="testimonials.php" class="btn-glass"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" id="testimonial-submit-btn" class="<?= $action === 'add' ? 'btn-success-glow' : 'btn-aurora' ?>">
                    <i class="fas fa-save"></i> <?= $action === 'add' ? 'Create Testimonial' : 'Update Testimonial' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'layout/footer.php'; ?>