<?php
// public_html/admin/contact_us.php
// DB Table: contact_submissions
// Columns: id (PK, AI), name, email, mobile, reason_type, subject, message, submitted_at
require_once 'layout/header.php';

$page_title = 'Contact Inquiries';
$action     = $_GET['action'] ?? 'view';
$record_id  = $_GET['id']     ?? null;
$message    = '';
$inquiry    = [];

// ── Handle DELETE ───────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    try {
        if (pdoExecute($pdo, "DELETE FROM contact_submissions WHERE id = ?", [$record_id])) {
            $message = "<div class='alert alert-success'><i class='fas fa-trash-alt'></i> Inquiry deleted.</div>";
        }
    } catch (Exception $e) { $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>"; }
    $action = 'view';
}

// ── Load Single Record ──────────────────────────────────────────
if ($action === 'view_single' && $record_id) {
    $stmt = pdoExecute($pdo, "SELECT * FROM contact_submissions WHERE id = ?", [$record_id]);
    $inquiry = $stmt ? $stmt->fetch() : null;
    if (!$inquiry) $action = 'view';
}

// ── Load All ────────────────────────────────────────────────────
if ($action === 'view') {
    $inquiries = $pdo->query("SELECT * FROM contact_submissions ORDER BY submitted_at DESC, id DESC")->fetchAll();
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-red"><i class="fas fa-envelope"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Internal log of messages submitted through the public website contact form</p>
    </div>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-list" style="color:var(--accent-6)"></i> Recent Inquiries (<?= count($inquiries ?? []) ?>)</h5>
        <div class="search-bar"><i class="fas fa-search"></i><input type="text" id="table-search" placeholder="Search inquiries…"></div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="contact-table">
            <thead><tr><th>Timestamp</th><th>Sender</th><th>Subject</th><th>Type</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($inquiries ?? [] as $i): ?>
                <tr>
                    <td><div class="cell-muted" style="font-size:.7rem"><?= date('M j, Y · H:i', strtotime($i['submitted_at'])) ?></div></td>
                    <td>
                        <div class="cell-primary"><?= htmlspecialchars($i['name']) ?></div>
                        <div class="cell-muted"><?= htmlspecialchars($i['email']) ?> | <?= htmlspecialchars($i['mobile']) ?></div>
                    </td>
                    <td><div class="cell-primary" style="font-size:.82rem;max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($i['subject']) ?></div></td>
                    <td><span class="badge-glass badge-info"><?= htmlspecialchars($i['reason_type'] ?? 'General') ?></span></td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=view_single&id=<?= $i['id'] ?>" class="btn-icon btn-icon-edit" title="Read"><i class="fas fa-eye"></i></a>
                            <a href="?action=delete&id=<?= $i['id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($inquiries)): ?><tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--text-muted)">Inbox is clean. No inquiries found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'view_single' && $inquiry): ?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title"><i class="fas fa-envelope-open-text" style="color:var(--accent-6)"></i> Inquiry Details</h5>
        <a href="contact_us.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <div class="row g-4">
            <div class="col-md-4">
                <div style="background:rgba(255,255,255,0.03);padding:1.5rem;border-radius:16px;border:1px solid var(--border-glass)">
                    <div class="form-section-title" style="margin-top:0">Sender Profile</div>
                    <div style="display:flex;flex-direction:column;gap:.75rem">
                        <div><small style="color:var(--text-muted);display:block;font-size:0.65rem;text-transform:uppercase;font-weight:700">Full Name</small><span style="color:var(--text-primary);font-weight:600"><?= htmlspecialchars($inquiry['name']) ?></span></div>
                        <div><small style="color:var(--text-muted);display:block;font-size:0.65rem;text-transform:uppercase;font-weight:700">Email Address</small><a href="mailto:<?= htmlspecialchars($inquiry['email']) ?>" style="color:var(--accent-1);text-decoration:none"><?= htmlspecialchars($inquiry['email']) ?></a></div>
                        <div><small style="color:var(--text-muted);display:block;font-size:0.65rem;text-transform:uppercase;font-weight:700">Mobile Number</small><span style="color:var(--text-primary)"><?= htmlspecialchars($inquiry['mobile']) ?></span></div>
                        <div><small style="color:var(--text-muted);display:block;font-size:0.65rem;text-transform:uppercase;font-weight:700">Submission Time</small><span style="color:var(--text-primary)"><?= date('l, F j, Y · H:i', strtotime($inquiry['submitted_at'])) ?></span></div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div style="background:rgba(255,255,255,0.03);padding:1.5rem;border-radius:16px;border:1px solid var(--border-glass)">
                    <div class="form-section-title" style="margin-top:0">Message Content</div>
                    <div style="margin-bottom:1.5rem">
                        <span class="badge-glass badge-purple" style="margin-bottom:.5rem"><?= htmlspecialchars($inquiry['reason_type'] ?? 'General Inquiry') ?></span>
                        <h4 style="color:var(--text-primary);font-weight:700;margin:0"><?= htmlspecialchars($inquiry['subject']) ?></h4>
                    </div>
                    <div style="background:rgba(0,0,0,0.2);padding:1.5rem;border-radius:12px;color:var(--text-secondary);font-size:.95rem;line-height:1.7;white-space:pre-wrap;border-left:4px solid var(--accent-6)"><?= htmlspecialchars($inquiry['message']) ?></div>
                    
                    <div style="display:flex;gap:1rem;margin-top:2rem">
                        <a href="mailto:<?= htmlspecialchars($inquiry['email']) ?>?subject=RE: <?= urlencode($inquiry['subject']) ?>" class="btn-aurora"><i class="fas fa-reply"></i> Reply via Email</a>
                        <a href="?action=delete&id=<?= $inquiry['id'] ?>" class="btn-glass delete-confirm" style="color:var(--accent-6)"><i class="fas fa-trash-alt"></i> Delete Forever</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'layout/footer.php'; ?>