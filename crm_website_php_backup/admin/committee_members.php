<?php
// public_html/admin/committee_members.php
// DB Table: committee_members
// Columns: id (PK, AI), committee_id, asso_id, academic_year
require_once 'layout/header.php';

$page_title = 'Committee Assignments';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$assignment = [];

// Pre-load data
try {
    $committees     = $pdo->query("SELECT * FROM committees ORDER BY committee_name ASC")->fetchAll();
    $master_members = $pdo->query("SELECT asso_id, name, batch FROM master ORDER BY name ASC")->fetchAll();
} catch (PDOException $e) { $committees = $master_members = []; }

// ── Handle POST (Add / Edit) ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_member']) || isset($_POST['edit_member']))) {
    $is_edit     = isset($_POST['edit_member']);
    $original_id = $_POST['original_id'] ?? null;

    $committee_id  = (int)$_POST['committee_id'];
    $asso_id       = trim($_POST['asso_id']);   // VARCHAR e.g. ASTRA_23_1005
    $academic_year = trim($_POST['academic_year']);

    try {
        if ($is_edit && $original_id) {
            $sql    = "UPDATE committee_members SET committee_id=?, asso_id=?, academic_year=? WHERE id=?";
            $params = [$committee_id, $asso_id, $academic_year, $original_id];
        } else {
            // Check for duplicates
            $check = $pdo->prepare("SELECT id FROM committee_members WHERE committee_id=? AND asso_id=? AND academic_year=?");
            $check->execute([$committee_id, $asso_id, $academic_year]);
            if ($check->fetch()) throw new Exception("This member is already assigned to this committee for the selected year.");

            $sql    = "INSERT INTO committee_members (committee_id, asso_id, academic_year) VALUES (?,?,?)";
            $params = [$committee_id, $asso_id, $academic_year];
        }

        if (pdoExecute($pdo, $sql, $params)) {
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Assignment saved!</div>";
            $action  = 'view';
        } else { throw new Exception("Database operation failed."); }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
        $action  = $is_edit ? 'edit' : 'add';
        $assignment = $_POST;
    }
}

// ── Handle DELETE ──────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    try {
        if (pdoExecute($pdo, "DELETE FROM committee_members WHERE id = ?", [$record_id])) {
            $message = "<div class='alert alert-success'>Assignment removed successfully.</div>";
        }
    } catch (Exception $e) { $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>"; }
    $action = 'view';
}

// ── Load Edit ──────────────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt = pdoExecute($pdo, "SELECT * FROM committee_members WHERE id = ?", [$record_id]);
    $assignment = $stmt ? $stmt->fetch() : null;
    if (!$assignment) $action = 'view';
}

// ── Load All ────────────────────────────────────────────────────
if ($action === 'view') {
    $sql = "SELECT cm.id, cm.academic_year, c.committee_name, m.name, m.batch, m.img_url
            FROM committee_members cm
            JOIN committees c ON cm.committee_id = c.committee_id
            JOIN master m ON cm.asso_id = m.asso_id
            ORDER BY cm.academic_year DESC, c.committee_name ASC";
    $memberships = $pdo->query($sql)->fetchAll();
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-cyan"><i class="fas fa-user-shield"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Assign members to specific association committees and roles</p>
    </div>
    <?php if ($action === 'view'): ?>
    <a href="?action=add" class="btn-aurora" id="add-assignment-btn"><i class="fas fa-plus"></i> New Assignment</a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header" style="flex-wrap: wrap; gap: 1rem;">
        <h5 class="glass-card-title"><i class="fas fa-layer-group" style="color:var(--accent-3)"></i> Active Memberships (<?= count($memberships ?? []) ?>)</h5>
        
        <div style="display:flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
            <select id="filter-academic-year" class="form-select form-select-sm" style="width: auto; background-color: rgba(255,255,255,0.05); color: #fff; border: 1px solid var(--border-glass);">
                <option value="">All Years</option>
                <?php 
                $unique_years = array_unique(array_column($memberships, 'academic_year'));
                rsort($unique_years);
                foreach($unique_years as $y): ?>
                    <option value="<?= htmlspecialchars($y) ?>"><?= htmlspecialchars($y) ?></option>
                <?php endforeach; ?>
            </select>
            
            <select id="filter-committee" class="form-select form-select-sm" style="width: auto; background-color: rgba(255,255,255,0.05); color: #fff; border: 1px solid var(--border-glass);">
                <option value="">All Committees</option>
                <?php foreach($committees as $c): ?>
                    <option value="<?= htmlspecialchars($c['committee_name']) ?>"><?= htmlspecialchars($c['committee_name']) ?></option>
                <?php endforeach; ?>
            </select>

            <div class="search-bar"><i class="fas fa-search"></i><input type="text" id="table-search" placeholder="Search member name…"></div>
        </div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="cm-table">
            <thead><tr><th>Member</th><th>Committee</th><th>Academic Year</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($memberships ?? [] as $m): ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:.6rem">
                            <?php if (!empty($m['img_url'])): ?>
                                <img src="<?= BASE_URL . $m['img_url'] ?>" class="table-avatar" alt="">
                            <?php else: ?>
                                <div class="table-avatar-placeholder"><?= strtoupper(substr($m['name'] ?? 'U', 0, 1)) ?></div>
                            <?php endif; ?>
                            <div>
                                <div class="cell-primary"><?= htmlspecialchars($m['name'] ?? '') ?></div>
                                <div class="cell-muted">Batch: <?= htmlspecialchars($m['batch'] ?? '') ?></div>
                            </div>
                        </div>
                    </td>
                    <td><div class="cell-primary"><?= htmlspecialchars($m['committee_name']) ?></div></td>
                    <td><span class="badge-glass badge-info"><?= htmlspecialchars($m['academic_year']) ?></span></td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= $m['id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= $m['id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Remove"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($memberships)): ?><tr><td colspan="4" style="text-align:center;padding:2rem;color:var(--text-muted)">No committee assignments yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-<?= $action === 'add' ? 'plus-circle' : 'pen-to-square' ?>" style="color:var(--accent-3)"></i>
            <?= $action === 'add' ? 'Add Committee Assignment' : 'Edit Membership' ?>
        </h5>
        <a href="committee_members.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <form action="committee_members.php" method="POST" id="cm-form">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="original_id" value="<?= $assignment['id'] ?>">
                <input type="hidden" name="edit_member" value="1">
            <?php else: ?>
                <input type="hidden" name="add_member" value="1">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Member <span style="color:var(--accent-6)">*</span></label>
                    <select name="asso_id" id="asso-select" class="form-select select2-searchable" required>
                        <option value="">— Search & Choose Member —</option>
                        <?php foreach($master_members as $m): ?>
                            <option value="<?= $m['asso_id'] ?>" <?= (($assignment['asso_id'] ?? '') == $m['asso_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['name']) ?> (Batch: <?= htmlspecialchars($m['batch']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Committee <span style="color:var(--accent-6)">*</span></label>
                    <select name="committee_id" class="form-select" required>
                        <option value="">— Choose Committee —</option>
                        <?php foreach($committees as $c): ?>
                            <option value="<?= $c['committee_id'] ?>" <?= (($assignment['committee_id'] ?? '') == $c['committee_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['committee_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Academic Year <span style="color:var(--accent-6)">*</span></label>
                    <select name="academic_year" class="form-select" required>
                        <?php 
                        $current_selected_year = htmlspecialchars($assignment['academic_year'] ?? '');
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
            </div>

            <div style="display:flex;justify-content:space-between;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="committee_members.php" class="btn-glass"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" class="btn-aurora">
                    <i class="fas fa-save"></i> <?= $action === 'add' ? 'Assign To Committee' : 'Update Assignment' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
<!-- Select2 Library for Member Search functionality -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
/* Custom Styling to fit Select2 inside the Astra Dashboard Glass Theme */
.select2-container--default .select2-selection--single {
    background-color: rgba(15, 23, 41, 0.4);
    border: 1px solid var(--border-glass, rgba(255,255,255,0.1));
    border-radius: 8px;
    height: 40px;
    display: flex;
    align-items: center;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: var(--text-main, #fff);
    padding-left: 12px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 38px;
}
.select2-dropdown {
    background-color: var(--bg-card, #0f1729);
    border: 1px solid var(--border-glass, rgba(255,255,255,0.1));
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    z-index: 1050;
}
.select2-container--default .select2-search--dropdown .select2-search__field {
    background-color: rgba(255,255,255,0.05);
    border: 1px solid var(--border-glass, rgba(255,255,255,0.1));
    color: #fff;
    border-radius: 4px;
}
.select2-container--default .select2-results__option {
    color: #cbd5e1;
}
.select2-container--default .select2-results__option[aria-selected=true] {
    background-color: rgba(59, 130, 246, 0.3);
    color: #fff;
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: var(--accent-3, #06b6d4);
    color: #fff;
}
</style>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize searchable select
    $('.select2-searchable').select2({
        placeholder: "— Search & Choose Member —",
        allowClear: true,
        width: '100%'
    });

    // Custom filtering logic for Academic Year and Committee filters
    const yearFilter = document.getElementById('filter-academic-year');
    const commFilter = document.getElementById('filter-committee');
    const searchInput = document.getElementById('table-search');
    
    function applyFilters() {
        if (!yearFilter || !commFilter) return; // Only applies to View mode
        const yVal = yearFilter.value.toLowerCase();
        const cVal = commFilter.value.toLowerCase();
        const sVal = searchInput ? searchInput.value.toLowerCase() : '';

        const rows = document.querySelectorAll('#cm-table tbody tr');
        rows.forEach(row => {
            // Note: columns are Member(0), Committee(1), Academic Year(2)
            const committeeText = row.cells[1] ? row.cells[1].textContent.toLowerCase() : '';
            const yearText = row.cells[2] ? row.cells[2].textContent.toLowerCase() : '';
            const allText = row.textContent.toLowerCase();

            const matchYear = yVal === '' || yearText.includes(yVal);
            const matchComm = cVal === '' || committeeText.includes(cVal);
            const matchSearch = sVal === '' || allText.includes(sVal);

            row.style.display = (matchYear && matchComm && matchSearch) ? '' : 'none';
        });
    }

    if(yearFilter) yearFilter.addEventListener('change', applyFilters);
    if(commFilter) commFilter.addEventListener('change', applyFilters);
    if(searchInput) searchInput.addEventListener('input', applyFilters);
});
</script>

<?php require_once 'layout/footer.php'; ?>