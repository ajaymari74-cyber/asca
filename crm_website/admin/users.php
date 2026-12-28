<?php
// public_html/admin/users.php
// DB Table: users
// Columns: user_id (PK, AI), username, password (hashed), email, role ENUM('admin','staff'), created_at
require_once 'layout/header.php';

// Enforce Admin Role (Only admins can manage users)
if ($_SESSION['role'] !== 'admin') {
    echo "<div class='alert alert-danger m-4'>Access Denied: You do not have permission to manage admin users.</div>";
    require_once 'layout/footer.php';
    exit;
}

$page_title = 'System Administrators';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$user       = [];

// ── Handle POST ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_user']) || isset($_POST['edit_user']))) {
    $is_edit     = isset($_POST['edit_user']);
    $original_id = $_POST['original_id'] ?? null;

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $role     = $_POST['role'] ?? 'staff';
    $pwd      = $_POST['password'] ?? '';
    $pwd_conf = $_POST['password_confirm'] ?? '';

    try {
        if ($is_edit && $original_id) {
            $sql_parts = ["username=?, email=?, role=?"];
            $params = [$username, $email, $role];
            
            if (!empty($pwd)) {
                if ($pwd !== $pwd_conf) throw new Exception("Passwords do not match.");
                if (strlen($pwd) < 6) throw new Exception("Password too short (min 6 chars).");
                $sql_parts[] = "password=?";
                $params[] = password_hash($pwd, PASSWORD_DEFAULT);
            }
            
            $params[] = $original_id;
            $sql = "UPDATE users SET " . implode(', ', $sql_parts) . " WHERE user_id=?";
            if (pdoExecute($pdo, $sql, $params)) {
                $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> User updated!</div>";
                $action = 'view';
            }
        } else {
            if (empty($pwd)) throw new Exception("Password is required for new users.");
            if ($pwd !== $pwd_conf) throw new Exception("Passwords do not match.");
            
            $hash = password_hash($pwd, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)";
            if (pdoExecute($pdo, $sql, [$username, $hash, $email, $role])) {
                $message = "<div class='alert alert-success'><i class='fas fa-plus-circle'></i> New administrator added!</div>";
                $action = 'view';
            }
        }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
        $action  = $is_edit ? 'edit' : 'add';
        $user    = $_POST;
    }
}

// ── Handle DELETE ───────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    if ($record_id == $_SESSION['user_id']) {
        $message = "<div class='alert alert-warning'>You cannot delete your own account!</div>";
    } else {
        try {
            if (pdoExecute($pdo, "DELETE FROM users WHERE user_id = ?", [$record_id])) {
                $message = "<div class='alert alert-success'><i class='fas fa-trash-alt'></i> Administrator removed.</div>";
            }
        } catch (Exception $e) { $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>"; }
    }
    $action = 'view';
}

// ── Load Edit ───────────────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt = pdoExecute($pdo, "SELECT user_id, username, email, role FROM users WHERE user_id = ?", [$record_id]);
    $user = $stmt ? $stmt->fetch() : null;
    if (!$user) $action = 'view';
}

// ── Load All ────────────────────────────────────────────────────
if ($action === 'view') {
    $users = $pdo->query("SELECT user_id, username, email, role, created_at FROM users ORDER BY user_id ASC")->fetchAll();
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-red"><i class="fas fa-shield-halved"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Manage administrative access and system roles</p>
    </div>
    <?php if ($action === 'view'): ?>
    <a href="?action=add" class="btn-aurora" id="add-user-btn"><i class="fas fa-plus"></i> Create Admin</a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-user-lock" style="color:var(--accent-6)"></i> Current Administrators (<?= count($users ?? []) ?>)</h5>
        <div class="search-bar"><i class="fas fa-search"></i><input type="text" id="table-search" placeholder="Search admins…"></div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="users-table">
            <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($users ?? [] as $u): ?>
                <tr>
                    <td><span class="text-muted" style="font-size:.75rem">#<?= $u['user_id'] ?></span></td>
                    <td><div class="cell-primary"><?= htmlspecialchars($u['username']) ?></div></td>
                    <td><div class="cell-muted"><?= htmlspecialchars($u['email'] ?? '—') ?></div></td>
                    <td>
                        <span class="badge-glass <?= $u['role'] === 'admin' ? 'badge-active' : 'badge-neutral' ?>">
                            <i class="fas <?= $u['role'] === 'admin' ? 'fa-crown' : 'fa-user' ?> me-1"></i> <?= ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td><div class="cell-muted" style="font-size:.7rem"><?= date('M j, Y', strtotime($u['created_at'])) ?></div></td>
                    <td>
                        <?php if ($u['user_id'] != $_SESSION['user_id']): ?>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= $u['user_id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= $u['user_id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                        <?php else: ?>
                            <span class="badge-glass badge-info" style="font-size:.65rem">Current User</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-<?= $action === 'add' ? 'plus-circle' : 'pen-to-square' ?>" style="color:var(--accent-6)"></i>
            <?= $action === 'add' ? 'Register New Admin' : 'Edit System User' ?>
        </h5>
        <a href="users.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <form action="users.php" method="POST" id="user-form">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="original_id" value="<?= $user['user_id'] ?>">
                <input type="hidden" name="edit_user" value="1">
            <?php else: ?>
                <input type="hidden" name="add_user" value="1">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Username <span style="color:var(--accent-6)">*</span></label>
                    <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($user['username'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label">System Role</label>
                    <div style="display:flex;gap:1.5rem;margin-top:.5rem">
                        <label class="form-label" style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
                            <input type="radio" name="role" value="staff" <?= ($user['role'] ?? 'staff') == 'staff' ? 'checked' : '' ?>> Staff (Editor)
                        </label>
                        <label class="form-label" style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
                            <input type="radio" name="role" value="admin" <?= ($user['role'] ?? '') == 'admin' ? 'checked' : '' ?>> Administrator (Full Access)
                        </label>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Password <?= $action === 'edit' ? '(Empty to keep)' : '<span style="color:var(--accent-6)">*</span>' ?></label>
                    <input type="password" class="form-control" name="password" <?= $action === 'add' ? 'required' : '' ?>>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" name="password_confirm" <?= $action === 'add' ? 'required' : '' ?>>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="users.php" class="btn-glass"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" id="user-submit-btn" class="<?= $action === 'add' ? 'btn-success-glow' : 'btn-aurora' ?>">
                    <i class="fas fa-save"></i> <?= $action === 'add' ? 'Create User' : 'Update Access' ?>
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once 'layout/footer.php'; ?>