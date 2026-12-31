<?php
// public_html/admin/activities.php
// DB Table: activities
// Enhanced year-wise banner, invitation image, PDF report, report content,
// chief guest name, and multi-image report gallery upload manager.
require_once 'layout/header.php';

$page_title = 'Association Activities';
$action     = $_GET['action'] ?? 'view';
$record_id  = isset($_GET['id']) ? (int)$_GET['id'] : null;
$filter_yr  = trim($_GET['year'] ?? '');
$message    = '';
$activity   = [];

// Ensure extended columns exist gracefully (MariaDB supports IF NOT EXISTS)
function ensureActivityColumns(PDO $pdo): array {
    $cols = [];
    try {
        foreach ($pdo->query("SHOW COLUMNS FROM activities")->fetchAll() as $row) {
            $cols[$row['Field']] = true;
        }
        $migrations = [
            'chief_guest_name' => "ALTER TABLE activities ADD COLUMN chief_guest_name VARCHAR(255) DEFAULT NULL",
            'invitation_url'   => "ALTER TABLE activities ADD COLUMN invitation_url VARCHAR(500) DEFAULT NULL",
            'report_gallery'   => "ALTER TABLE activities ADD COLUMN report_gallery LONGTEXT DEFAULT NULL",
            'report_content'   => "ALTER TABLE activities ADD COLUMN report_content LONGTEXT DEFAULT NULL",
        ];
        foreach ($migrations as $col => $sql) {
            if (!isset($cols[$col])) {
                try {
                    $pdo->exec($sql);
                    $cols[$col] = true;
                } catch (Throwable $e) {
                    // Column migration skipped if ALTER privilege denied
                }
            }
        }
    } catch (Throwable $e) {
        // Ignore
    }
    return $cols;
}

$act_cols = ensureActivityColumns($pdo);

function parseGalleryJson(?string $raw): array {
    if (!$raw) return [];
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) return [];
    return array_values(array_filter(array_map('trim', $decoded)));
}

function sanitizeYearFolder(string $year): string {
    $clean = preg_replace('/[^0-9\-]/', '', trim($year));
    if (empty($clean)) {
        $y = (int)date('Y');
        $clean = $y . '-' . ($y + 1);
    }
    return $clean;
}

// ── Handle POST (Add / Edit) ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_activity']) || isset($_POST['edit_activity']))) {
    $is_edit     = isset($_POST['edit_activity']);
    $original_id = !empty($_POST['original_id']) ? (int)$_POST['original_id'] : null;

    $title            = trim($_POST['title'] ?? '');
    $event_date       = !empty($_POST['event_date']) ? $_POST['event_date'] : null;
    $venue            = trim($_POST['venue'] ?? '');
    $academic_year    = sanitizeYearFolder($_POST['academic_year'] ?? '');
    $chief_guest_name = trim($_POST['chief_guest_name'] ?? '');
    $description      = trim($_POST['description'] ?? '');
    $report_title     = trim($_POST['report_title'] ?? '');
    $report_content   = trim($_POST['report_content'] ?? '');
    $has_report       = isset($_POST['has_report']) ? 1 : 0;

    $current_banner     = $_POST['current_banner_url'] ?? null;
    $current_invitation = $_POST['current_invitation_url'] ?? null;
    $current_pdf        = $_POST['current_pdf_url'] ?? null;
    $existing_gallery   = parseGalleryJson($_POST['current_report_gallery'] ?? '[]');

    $banner_url     = $current_banner;
    $invitation_url = $current_invitation;
    $pdf_url        = $current_pdf;

    // Remove selected existing gallery images
    $remove_gallery = isset($_POST['remove_gallery']) && is_array($_POST['remove_gallery'])
        ? $_POST['remove_gallery'] : [];
    if (!empty($remove_gallery)) {
        $kept = [];
        foreach ($existing_gallery as $gUrl) {
            if (in_array($gUrl, $remove_gallery, true)) {
                deleteFile($gUrl, dirname(__DIR__) . '/');
            } else {
                $kept[] = $gUrl;
            }
        }
        $existing_gallery = $kept;
    }

    // Remove invitation if requested
    if (!empty($_POST['remove_invitation']) && $current_invitation) {
        deleteFile($current_invitation, dirname(__DIR__) . '/');
        $invitation_url = null;
    }

    // Remove banner if requested
    if (!empty($_POST['remove_banner']) && $current_banner) {
        deleteFile($current_banner, dirname(__DIR__) . '/');
        $banner_url = null;
    }

    // Year-wise organized upload folders
    $base_dir = dirname(__DIR__) . '/uploads/' . $academic_year . '/activities/';
    $base_rel = 'uploads/' . $academic_year . '/activities/';

    $banner_dir     = $base_dir . 'banners/';
    $banner_rel     = $base_rel . 'banners/';
    $invite_dir     = $base_dir . 'invitations/';
    $invite_rel     = $base_rel . 'invitations/';
    $gallery_dir    = $base_dir . 'gallery/';
    $gallery_rel    = $base_rel . 'gallery/';
    $pdf_dir        = $base_dir . 'documents/';
    $pdf_rel        = $base_rel . 'documents/';

    $img_mimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    try {
        // 1. Banner image upload (year-wise)
        if (isset($_FILES['banner_url']) && $_FILES['banner_url']['error'] === UPLOAD_ERR_OK) {
            $new = uploadFile($_FILES['banner_url'], $banner_dir, $banner_rel, $img_mimes, 10 * 1024 * 1024);
            if ($new) {
                if ($is_edit && $current_banner) deleteFile($current_banner, dirname(__DIR__) . '/');
                $banner_url = $new;
            } else {
                $message .= "<div class='alert alert-warning'>Banner image upload failed (check type/size max 10MB).</div>";
            }
        }

        // 2. Invitation image upload (year-wise)
        if (isset($_FILES['invitation_url']) && $_FILES['invitation_url']['error'] === UPLOAD_ERR_OK) {
            $new = uploadFile($_FILES['invitation_url'], $invite_dir, $invite_rel, $img_mimes, 10 * 1024 * 1024);
            if ($new) {
                if ($is_edit && $current_invitation) deleteFile($current_invitation, dirname(__DIR__) . '/');
                $invitation_url = $new;
            } else {
                $message .= "<div class='alert alert-warning'>Invitation image upload failed (check type/size max 10MB).</div>";
            }
        }

        // 3. Report PDF upload (year-wise)
        if (isset($_FILES['report_pdf_url']) && $_FILES['report_pdf_url']['error'] === UPLOAD_ERR_OK) {
            $new = uploadFile($_FILES['report_pdf_url'], $pdf_dir, $pdf_rel, ['application/pdf'], 25 * 1024 * 1024);
            if ($new) {
                if ($is_edit && $current_pdf) deleteFile($current_pdf, dirname(__DIR__) . '/');
                $pdf_url = $new;
            } else {
                $message .= "<div class='alert alert-warning'>PDF report upload failed (max 25MB PDF).</div>";
            }
        }

        // 4. Multi-image Report Gallery upload (single-click bulk)
        $uploaded_gallery_count = 0;
        if (isset($_FILES['report_gallery']) && is_array($_FILES['report_gallery']['name'])) {
            $total_files = count($_FILES['report_gallery']['name']);
            for ($i = 0; $i < $total_files; $i++) {
                if (($_FILES['report_gallery']['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                    $file_arr = [
                        'name'     => $_FILES['report_gallery']['name'][$i],
                        'type'     => $_FILES['report_gallery']['type'][$i],
                        'tmp_name' => $_FILES['report_gallery']['tmp_name'][$i],
                        'error'    => $_FILES['report_gallery']['error'][$i],
                        'size'     => $_FILES['report_gallery']['size'][$i],
                    ];
                    $new = uploadFile($file_arr, $gallery_dir, $gallery_rel, $img_mimes, 10 * 1024 * 1024);
                    if ($new) {
                        $existing_gallery[] = $new;
                        $uploaded_gallery_count++;
                    }
                }
            }
        }

        $report_gallery_json = json_encode(array_values($existing_gallery), JSON_UNESCAPED_SLASHES);

        // Auto-enable has_report if report assets were provided
        if (!empty($pdf_url) || !empty($invitation_url) || !empty($report_content) || !empty($existing_gallery)) {
            $has_report = 1;
        }

        // Build dynamic column map so it works safely with any schema version
        $data = [
            'title'          => $title,
            'event_date'     => $event_date,
            'venue'          => $venue,
            'academic_year'  => $academic_year,
            'description'    => $description,
            'banner_url'     => $banner_url,
            'report_title'   => $report_title,
            'report_pdf_url' => $pdf_url,
            'has_report'     => $has_report,
        ];
        if (!empty($act_cols['chief_guest_name'])) $data['chief_guest_name'] = $chief_guest_name;
        if (!empty($act_cols['invitation_url']))   $data['invitation_url']   = $invitation_url;
        if (!empty($act_cols['report_gallery']))   $data['report_gallery']   = $report_gallery_json;
        if (!empty($act_cols['report_content']))   $data['report_content']   = $report_content;

        if ($is_edit && $original_id) {
            $sets = [];
            $params = [];
            foreach ($data as $k => $v) {
                $sets[] = "`$k` = ?";
                $params[] = $v;
            }
            $params[] = $original_id;
            $sql = "UPDATE activities SET " . implode(', ', $sets) . " WHERE activity_id = ?";
        } else {
            $cols_sql = '`' . implode('`, `', array_keys($data)) . '`';
            $ph_sql   = implode(', ', array_fill(0, count($data), '?'));
            $params   = array_values($data);
            $sql      = "INSERT INTO activities ($cols_sql) VALUES ($ph_sql)";
        }

        if (pdoExecute($pdo, $sql, $params)) {
            if (function_exists('invalidateCatalystCache')) {
                invalidateCatalystCache(['activities:', 'home:']);
            }
            $extra = $uploaded_gallery_count > 0 ? " (+{$uploaded_gallery_count} gallery photos)" : '';
            $message .= "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Activity saved &amp; synced to mobile app{$extra}!</div>";
            $action = 'view';
        } else {
            throw new Exception("Database operation failed.");
        }
    } catch (Exception $e) {
        $message .= "<div class='alert alert-danger'><i class='fas fa-exclamation-circle'></i> " . htmlspecialchars($e->getMessage()) . "</div>";
        $action   = $is_edit ? 'edit' : 'add';
        $activity = $_POST;
        $activity['report_gallery'] = json_encode($existing_gallery);
    }
}

// ── Handle DELETE ──────────────────────────────────────────────
if ($action === 'delete' && $record_id) {
    try {
        $select_cols = 'banner_url, report_pdf_url';
        if (!empty($act_cols['invitation_url'])) $select_cols .= ', invitation_url';
        if (!empty($act_cols['report_gallery'])) $select_cols .= ', report_gallery';
        $stmt = pdoExecute($pdo, "SELECT $select_cols FROM activities WHERE activity_id = ?", [$record_id]);
        $old  = $stmt ? $stmt->fetch() : [];
        if (pdoExecute($pdo, "DELETE FROM activities WHERE activity_id = ?", [$record_id])) {
            if (!empty($old['banner_url']))     deleteFile($old['banner_url'],     dirname(__DIR__) . '/');
            if (!empty($old['invitation_url'])) deleteFile($old['invitation_url'], dirname(__DIR__) . '/');
            if (!empty($old['report_pdf_url'])) deleteFile($old['report_pdf_url'], dirname(__DIR__) . '/');
            foreach (parseGalleryJson($old['report_gallery'] ?? null) as $gFile) {
                deleteFile($gFile, dirname(__DIR__) . '/');
            }
            if (function_exists('invalidateCatalystCache')) {
                invalidateCatalystCache(['activities:', 'home:']);
            }
            $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Activity &amp; associated files deleted.</div>";
        }
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
    }
    $action = 'view';
}

// ── Load Edit ──────────────────────────────────────────────────
if ($action === 'edit' && $record_id) {
    $stmt     = pdoExecute($pdo, "SELECT * FROM activities WHERE activity_id = ?", [$record_id]);
    $activity = $stmt ? $stmt->fetch() : null;
    if (!$activity) $action = 'view';
}

// ── Load All + Years ───────────────────────────────────────────
$all_years = [];
if ($action === 'view') {
    $all_years = $pdo->query(
        "SELECT DISTINCT academic_year FROM activities WHERE academic_year IS NOT NULL AND academic_year != '' ORDER BY academic_year DESC"
    )->fetchAll(PDO::FETCH_COLUMN);

    if ($filter_yr !== '' && $filter_yr !== 'All') {
        $stmt = pdoExecute(
            $pdo,
            "SELECT a.*, COUNT(cg.guest_id) AS guest_count
             FROM activities a
             LEFT JOIN chief_guests cg ON a.activity_id = cg.activity_id
             WHERE a.academic_year = ?
             GROUP BY a.activity_id
             ORDER BY a.event_date DESC, a.activity_id DESC",
            [$filter_yr]
        );
        $activities = $stmt ? $stmt->fetchAll() : [];
    } else {
        $activities = $pdo->query(
            "SELECT a.*, COUNT(cg.guest_id) AS guest_count
             FROM activities a
             LEFT JOIN chief_guests cg ON a.activity_id = cg.activity_id
             GROUP BY a.activity_id
             ORDER BY a.academic_year DESC, a.event_date DESC, a.activity_id DESC"
        )->fetchAll();
    }
}
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-green"><i class="fas fa-calendar-check"></i></span>
            <?= $page_title ?>
        </h1>
        <p class="page-subtitle">Year-wise event banners, invitations, reports &amp; multi-photo report galleries</p>
    </div>
    <?php if ($action === 'view'): ?>
    <a href="?action=add" class="btn-aurora" id="add-activity-btn"><i class="fas fa-plus"></i> Add Activity</a>
    <?php endif; ?>
</div>

<?= $message ?>

<?php if ($action === 'view'): ?>
<div class="glass-card">
    <div class="glass-card-header" style="flex-wrap:wrap;gap:1rem">
        <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap">
            <h5 class="glass-card-title" style="margin:0"><i class="fas fa-list" style="color:var(--accent-4)"></i> Activities (<?= count($activities ?? []) ?>)</h5>
            <div style="display:flex;gap:.35rem;flex-wrap:wrap">
                <a href="activities.php" class="badge-glass <?= $filter_yr === '' ? 'badge-active' : '' ?>" style="text-decoration:none;padding:.35rem .7rem">All Years</a>
                <?php foreach ($all_years as $yr): ?>
                <a href="?year=<?= urlencode($yr) ?>" class="badge-glass <?= $filter_yr === $yr ? 'badge-active' : 'badge-info' ?>" style="text-decoration:none;padding:.35rem .7rem"><?= htmlspecialchars($yr) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" id="table-search" placeholder="Search activities…">
        </div>
    </div>
    <div class="table-responsive-glass">
        <table class="astra-table" id="activities-table">
            <thead>
                <tr>
                    <th>Banner</th>
                    <th>Title &amp; Guest</th>
                    <th>Date</th>
                    <th>Year</th>
                    <th>Report Assets</th>
                    <th>Guests</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($activities ?? [] as $a):
                    $g_items = parseGalleryJson($a['report_gallery'] ?? null);
                ?>
                <tr>
                    <td>
                        <?php if (!empty($a['banner_url'])): ?>
                            <img src="<?= BASE_URL . htmlspecialchars($a['banner_url']) ?>" alt="Banner" style="width:76px;height:48px;object-fit:contain;background:rgba(255,255,255,.04);border-radius:8px;border:1px solid var(--border-glass);padding:2px">
                        <?php else: ?>
                            <div style="width:76px;height:48px;border-radius:8px;background:rgba(16,185,129,.1);display:flex;align-items:center;justify-content:center">
                                <i class="fas fa-image" style="color:var(--accent-4);font-size:.8rem"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="cell-primary"><?= htmlspecialchars($a['title']) ?></div>
                        <div class="cell-muted">
                            <?= !empty($a['venue']) ? '<i class="fas fa-map-marker-alt"></i> ' . htmlspecialchars($a['venue']) : '' ?>
                            <?= !empty($a['chief_guest_name']) ? ' &bull; Guest: ' . htmlspecialchars($a['chief_guest_name']) : '' ?>
                        </div>
                    </td>
                    <td><?= $a['event_date'] ? date('M j, Y', strtotime($a['event_date'])) : '<span style="color:var(--text-muted)">—</span>' ?></td>
                    <td><span class="badge-glass badge-info"><?= htmlspecialchars($a['academic_year'] ?? '—') ?></span></td>
                    <td>
                        <div style="display:flex;gap:.35rem;flex-wrap:wrap">
                            <?php if (!empty($a['invitation_url'])): ?>
                            <a href="<?= BASE_URL . htmlspecialchars($a['invitation_url']) ?>" target="_blank" class="badge-glass badge-purple" style="text-decoration:none" title="View Invitation">
                                <i class="fas fa-envelope-open-text"></i> Invite
                            </a>
                            <?php endif; ?>
                            <?php if (count($g_items) > 0): ?>
                            <span class="badge-glass badge-info" title="Report gallery images">
                                <i class="fas fa-images"></i> <?= count($g_items) ?>
                            </span>
                            <?php endif; ?>
                            <?php if (!empty($a['report_pdf_url'])): ?>
                            <a href="<?= BASE_URL . htmlspecialchars($a['report_pdf_url']) ?>" target="_blank" class="badge-glass badge-active" style="text-decoration:none">
                                <i class="fas fa-file-pdf"></i> PDF
                            </a>
                            <?php endif; ?>
                            <?php if (empty($a['invitation_url']) && count($g_items) === 0 && empty($a['report_pdf_url']) && empty($a['report_content'])): ?>
                            <span style="color:var(--text-muted);font-size:.75rem">—</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <span class="badge-glass badge-purple"><?= (int)$a['guest_count'] ?></span>
                        <?php if ($a['guest_count'] > 0): ?>
                        <a href="chief_guests.php?activity_id=<?= (int)$a['activity_id'] ?>" class="btn-icon btn-icon-view" title="Manage Guests" style="margin-left:.25rem;display:inline-flex"><i class="fas fa-eye"></i></a>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="?action=edit&id=<?= (int)$a['activity_id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <a href="?action=delete&id=<?= (int)$a['activity_id'] ?>" class="btn-icon btn-icon-delete delete-confirm" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($activities)): ?>
                <tr><td colspan="7" style="text-align:center;padding:2.5rem;color:var(--text-muted)">No activities found for this filter. Add your first one!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'):
    $existing_gallery = parseGalleryJson($activity['report_gallery'] ?? null);
    $current_selected_year = $activity['academic_year'] ?? (date('Y') . '-' . (date('Y') + 1));
?>
<div class="glass-card">
    <div class="glass-card-header">
        <h5 class="glass-card-title">
            <i class="fas <?= $action === 'add' ? 'fa-calendar-plus' : 'fa-pen-to-square' ?>" style="color:var(--accent-4)"></i>
            <?= $action === 'add' ? 'Add New Activity' : 'Edit: ' . htmlspecialchars($activity['title'] ?? '') ?>
        </h5>
        <a href="activities.php" class="btn-glass" id="back-activities-btn"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="glass-card-body">
        <form action="activities.php" method="POST" enctype="multipart/form-data" id="activity-form">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="original_id" value="<?= (int)$activity['activity_id'] ?>">
                <input type="hidden" name="edit_activity" value="1">
                <input type="hidden" name="current_banner_url" value="<?= htmlspecialchars($activity['banner_url'] ?? '') ?>">
                <input type="hidden" name="current_invitation_url" value="<?= htmlspecialchars($activity['invitation_url'] ?? '') ?>">
                <input type="hidden" name="current_pdf_url" value="<?= htmlspecialchars($activity['report_pdf_url'] ?? '') ?>">
                <input type="hidden" name="current_report_gallery" value="<?= htmlspecialchars(json_encode($existing_gallery)) ?>">
            <?php else: ?>
                <input type="hidden" name="add_activity" value="1">
                <input type="hidden" name="current_report_gallery" value="[]">
            <?php endif; ?>

            <div class="form-section-title">1. Event Information</div>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Activity / Event Title <span style="color:var(--accent-6)">*</span></label>
                    <input type="text" class="form-control" name="title" id="activity-title" value="<?= htmlspecialchars($activity['title'] ?? '') ?>" required placeholder="e.g. National Level Technical Symposium">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Academic Year (folder separation) <span style="color:var(--accent-6)">*</span></label>
                    <select name="academic_year" class="form-select" required>
                        <?php
                        for ($year = 2020; $year <= 2030; $year++) {
                            $next_year = $year + 1;
                            $ay_val = "$year-$next_year";
                            $selected = ($current_selected_year === $ay_val) ? 'selected' : '';
                            echo "<option value=\"$ay_val\" $selected>$ay_val</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Event Date</label>
                    <input type="date" class="form-control" name="event_date" id="activity-date" value="<?= htmlspecialchars($activity['event_date'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Venue</label>
                    <input type="text" class="form-control" name="venue" id="activity-venue" value="<?= htmlspecialchars($activity['venue'] ?? '') ?>" placeholder="e.g. College Auditorium">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Chief Guest Name</label>
                    <input type="text" class="form-control" name="chief_guest_name" value="<?= htmlspecialchars($activity['chief_guest_name'] ?? '') ?>" placeholder="e.g. Dr. K. Kumar">
                </div>
                <div class="col-12">
                    <label class="form-label">Event Description / Summary</label>
                    <textarea class="form-control" name="description" id="activity-desc" rows="3" placeholder="Brief overview shown on Activities card…"><?= htmlspecialchars($activity['description'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-section-title" style="margin-top:1.75rem">2. Year-wise Banner &amp; Invitation (Shown Uncropped in Mobile App)</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label"><i class="fas fa-panorama" style="color:var(--accent-4)"></i> Event Banner Image (JPG/PNG/WEBP · max 10MB)</label>
                    <input type="file" class="form-control" name="banner_url" id="activity-banner" accept="image/*">
                    <small style="color:var(--text-muted)">Saved to: <code>uploads/&lt;year&gt;/activities/banners/</code></small>
                    <?php if ($action === 'edit' && !empty($activity['banner_url'])): ?>
                    <div class="img-preview-wrap" style="margin-top:.65rem;display:flex;align-items:center;gap:.75rem">
                        <img src="<?= BASE_URL . htmlspecialchars($activity['banner_url']) ?>" alt="Banner" style="width:120px;height:72px;object-fit:contain;background:rgba(255,255,255,.05);border-radius:8px;border:1px solid var(--border-glass);padding:3px">
                        <div>
                            <div class="img-preview-filename"><?= basename($activity['banner_url']) ?></div>
                            <label style="font-size:.78rem;color:#fb7185;cursor:pointer"><input type="checkbox" name="remove_banner" value="1"> Remove banner</label>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label"><i class="fas fa-envelope-open-text" style="color:#a78bfa"></i> Event Invitation Image (JPG/PNG/WEBP · max 10MB)</label>
                    <input type="file" class="form-control" name="invitation_url" id="activity-invitation" accept="image/*">
                    <small style="color:var(--text-muted)">Saved to: <code>uploads/&lt;year&gt;/activities/invitations/</code></small>
                    <?php if ($action === 'edit' && !empty($activity['invitation_url'])): ?>
                    <div class="img-preview-wrap" style="margin-top:.65rem;display:flex;align-items:center;gap:.75rem">
                        <img src="<?= BASE_URL . htmlspecialchars($activity['invitation_url']) ?>" alt="Invitation" style="width:120px;height:72px;object-fit:contain;background:rgba(255,255,255,.05);border-radius:8px;border:1px solid var(--border-glass);padding:3px">
                        <div>
                            <div class="img-preview-filename"><?= basename($activity['invitation_url']) ?></div>
                            <label style="font-size:.78rem;color:#fb7185;cursor:pointer"><input type="checkbox" name="remove_invitation" value="1"> Remove invitation</label>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-section-title" style="margin-top:1.75rem">3. Report Details, PDF &amp; Multi-Image Report Gallery</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Report Title</label>
                    <input type="text" class="form-control" name="report_title" id="activity-report-title" value="<?= htmlspecialchars($activity['report_title'] ?? '') ?>" placeholder="e.g. Symposium Proceedings 2025-26">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Report PDF (optional · max 25MB)</label>
                    <input type="file" class="form-control" name="report_pdf_url" id="activity-pdf" accept="application/pdf">
                    <?php if ($action === 'edit' && !empty($activity['report_pdf_url'])): ?>
                    <div style="margin-top:.4rem;font-size:.8rem"><i class="fas fa-file-pdf" style="color:var(--accent-6)"></i> <?= basename($activity['report_pdf_url']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-md-2 d-flex align-items-center" style="padding-top:1.5rem">
                    <div class="form-check form-switch" style="margin:0">
                        <input class="form-check-input" type="checkbox" name="has_report" id="has-report-toggle"
                            <?= !empty($activity['has_report']) ? 'checked' : '' ?> value="1">
                        <label class="form-check-label" for="has-report-toggle">Has Report</label>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Full Report Content (shown when user clicks Report button in mobile app)</label>
                    <textarea class="form-control" name="report_content" rows="5" placeholder="Write the detailed event report, outcomes, participant count, highlights…"><?= htmlspecialchars($activity['report_content'] ?? '') ?></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label"><i class="fas fa-images" style="color:#38bdf8"></i> Report Gallery Photos — Select Multiple in Single Click</label>
                    <div style="border:1.5px dashed rgba(56,189,248,.4);border-radius:14px;padding:1.1rem;background:rgba(56,189,248,.04)">
                        <input type="file" class="form-control" name="report_gallery[]" id="report-gallery-input" accept="image/*" multiple>
                        <small style="color:var(--text-muted);display:block;margin-top:.45rem">Hold Ctrl/Cmd or drag to select multiple event photos. Saved to <code>uploads/&lt;year&gt;/activities/gallery/</code></small>
                        <div id="gallery-new-preview" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(96px,1fr));gap:.6rem;margin-top:.75rem"></div>
                    </div>

                    <?php if (!empty($existing_gallery)): ?>
                    <div style="margin-top:1rem">
                        <div style="font-size:.82rem;font-weight:600;color:var(--text-secondary);margin-bottom:.5rem">Uploaded Report Photos (<?= count($existing_gallery) ?>) — check any to delete:</div>
                        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:.7rem">
                            <?php foreach ($existing_gallery as $gUrl): ?>
                            <label style="position:relative;border:1px solid var(--border-glass);border-radius:10px;padding:4px;background:rgba(255,255,255,.03);cursor:pointer;display:block">
                                <img src="<?= BASE_URL . htmlspecialchars($gUrl) ?>" alt="Gallery photo" style="width:100%;height:84px;object-fit:cover;border-radius:7px;display:block">
                                <div style="font-size:.72rem;color:#fb7185;margin-top:4px;text-align:center">
                                    <input type="checkbox" name="remove_gallery[]" value="<?= htmlspecialchars($gUrl) ?>"> Remove
                                </div>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:2rem;padding-top:1rem;border-top:1px solid var(--border-glass)">
                <a href="activities.php" class="btn-glass"><i class="fas fa-times"></i> Cancel</a>
                <button type="submit" id="activity-submit-btn" class="<?= $action === 'add' ? 'btn-success-glow' : 'btn-aurora' ?>">
                    <i class="fas fa-save"></i>
                    <?= $action === 'add' ? 'Save Activity' : 'Update Activity' ?>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('report-gallery-input')?.addEventListener('change', function(e) {
    const grid = document.getElementById('gallery-new-preview');
    if (!grid) return;
    grid.innerHTML = '';
    Array.from(e.target.files || []).forEach((file) => {
        if (!file.type.startsWith('image/')) return;
        const wrap = document.createElement('div');
        wrap.style.cssText = 'border:1px solid rgba(56,189,248,.3);border-radius:8px;overflow:hidden;background:rgba(0,0,0,.2)';
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.style.cssText = 'width:100%;height:72px;object-fit:cover;display:block';
        const cap = document.createElement('div');
        cap.textContent = file.name.slice(0, 14);
        cap.style.cssText = 'font-size:10px;padding:3px 5px;color:#cbd5e1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis';
        wrap.appendChild(img);
        wrap.appendChild(cap);
        grid.appendChild(wrap);
    });
});
</script>
<?php endif; ?>

<?php require_once 'layout/footer.php'; ?>
