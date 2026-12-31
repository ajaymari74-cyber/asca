<?php
// admin/index.php — 2026 Bento Command Center Dashboard with Live Metrics & Chart.js
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';
require_once 'layout/header.php';

$metrics = [
    ['label' => 'Master Members',   'table' => 'master',              'icon' => 'fa-users',           'gradient' => 'bg-aurora', 'link' => 'master.php'],
    ['label' => 'Question Bank',    'table' => 'question_papers',     'icon' => 'fa-book-open',       'gradient' => 'bg-cyan',   'link' => 'questionbank.php'],
    ['label' => 'Activities',       'table' => 'activities',          'icon' => 'fa-calendar-check',  'gradient' => 'bg-green',  'link' => 'activities.php'],
    ['label' => 'Placements',       'table' => 'placements',          'icon' => 'fa-graduation-cap',  'gradient' => 'bg-amber',  'link' => 'placement_students.php'],
    ['label' => 'Announcements',    'table' => 'announcements',       'icon' => 'fa-bullhorn',        'gradient' => 'bg-aurora', 'link' => 'announcements.php'],
    ['label' => 'Gallery Items',    'table' => 'gallery',             'icon' => 'fa-images',          'gradient' => 'bg-pink',   'link' => 'gallery.php'],
    ['label' => 'Partners',         'table' => 'partners',            'icon' => 'fa-handshake',       'gradient' => 'bg-green',  'link' => 'partners.php'],
    ['label' => 'Contact Inbox',    'table' => 'contact_submissions', 'icon' => 'fa-envelope',        'gradient' => 'bg-red',    'link' => 'contact_us.php'],
];

$chartLabels = [];
$chartValues = [];
foreach ($metrics as &$m) {
    $m['count'] = getMetricCount($m['table'], $pdo);
    $chartLabels[] = $m['label'];
    $chartValues[] = $m['count'];
}
unset($m);

$recent_activities = $pdo->query("SELECT title, event_date, academic_year FROM activities ORDER BY activity_id DESC LIMIT 5")->fetchAll();
$recent_announcements = $pdo->query("SELECT title, category, is_active FROM announcements ORDER BY announcement_id DESC LIMIT 4")->fetchAll();
$recent_inquiries = $pdo->query("SELECT id, name, subject, submitted_at FROM contact_submissions ORDER BY id DESC LIMIT 4")->fetchAll();
?>

<div class="page-header fade-in-up">
    <div class="page-title-group">
        <h1 class="page-title">
            <span class="page-title-icon bg-aurora"><i class="fas fa-gauge-high"></i></span>
            ASCA Command Center
        </h1>
        <p class="page-subtitle">Welcome back, <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></strong> · Every update syncs live to your Flutter mobile app · <?= date('l, F j, Y') ?></p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="logos.php" class="btn-glass"><i class="fas fa-swatchbook"></i> Manage Logos</a>
        <a href="questionbank.php?action=add&preset=bca" class="btn-aurora"><i class="fas fa-plus"></i> Add BCA Paper</a>
        <a href="announcements.php?action=add" class="btn-glass"><i class="fas fa-bullhorn"></i> Post Notice</a>
    </div>
</div>

<!-- Metric Bento Grid -->
<div class="metric-grid">
    <?php foreach ($metrics as $i => $m): ?>
    <a href="<?= ADMIN_URL . $m['link'] ?>" class="metric-card" style="animation-delay:<?= $i * 0.05 ?>s">
        <div class="metric-card-icon <?= $m['gradient'] ?>"><i class="fas <?= $m['icon'] ?>"></i></div>
        <div class="metric-card-value"><?= number_format($m['count']) ?></div>
        <div class="metric-card-label"><?= $m['label'] ?></div>
        <i class="fas <?= $m['icon'] ?> metric-card-bg-icon"></i>
    </a>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <!-- Data Overview Chart -->
    <div class="col-lg-8">
        <div class="glass-card h-100">
            <div class="glass-card-header">
                <h5 class="glass-card-title"><i class="fas fa-chart-column" style="color:var(--accent-2)"></i> Live Database Distribution</h5>
                <span class="badge-glass badge-active">Hostinger MySQL</span>
            </div>
            <div class="glass-card-body">
                <canvas id="astraMetricsChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="glass-card h-100">
            <div class="glass-card-header">
                <h5 class="glass-card-title"><i class="fas fa-bolt" style="color:var(--accent-5)"></i> Quick Actions</h5>
            </div>
            <div class="glass-card-body">
                <div class="quick-panel">
                    <a href="questionbank.php?action=add&preset=bca" class="quick-link">
                        <span class="quick-link-icon bg-cyan"><i class="fas fa-book-open text-white"></i></span>
                        Upload BCA Question Paper
                    </a>
                    <a href="announcements.php?action=add" class="quick-link">
                        <span class="quick-link-icon bg-aurora"><i class="fas fa-bullhorn text-white"></i></span>
                        Post Announcement
                    </a>
                    <a href="marquee_announcements.php?action=add" class="quick-link">
                        <span class="quick-link-icon bg-amber"><i class="fas fa-wave-square text-white"></i></span>
                        Update Home Ticker
                    </a>
                    <a href="settings.php" class="quick-link">
                        <span class="quick-link-icon bg-pink"><i class="fas fa-sliders text-white"></i></span>
                        Edit App Text & Social
                    </a>
                    <a href="partners.php?action=add" class="quick-link">
                        <span class="quick-link-icon bg-green"><i class="fas fa-handshake text-white"></i></span>
                        Add Partner / Recruiter
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-lg-6">
        <div class="glass-card h-100">
            <div class="glass-card-header">
                <h5 class="glass-card-title"><i class="fas fa-clock-rotate-left" style="color:var(--accent-1)"></i> Recent Activities</h5>
                <a href="activities.php" class="btn-glass" style="font-size:.75rem;padding:.3rem .75rem">Manage</a>
            </div>
            <div class="glass-card-body p-0">
                <?php if (empty($recent_activities)): ?>
                    <div class="p-4 text-center text-muted">No activities recorded yet.</div>
                <?php else: foreach ($recent_activities as $act): ?>
                    <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--border-glass)!important">
                        <div>
                            <div class="fw-semibold text-white"><?= htmlspecialchars($act['title']) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($act['academic_year'] ?? '—') ?><?= $act['event_date'] ? ' · ' . date('M j, Y', strtotime($act['event_date'])) : '' ?></small>
                        </div>
                        <span class="badge-glass badge-info">Event</span>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="glass-card h-100">
            <div class="glass-card-header">
                <h5 class="glass-card-title"><i class="fas fa-envelope-open" style="color:var(--accent-3)"></i> Latest Contact Inquiries</h5>
                <a href="contact_us.php" class="btn-glass" style="font-size:.75rem;padding:.3rem .75rem">Inbox</a>
            </div>
            <div class="glass-card-body p-0">
                <?php if (empty($recent_inquiries)): ?>
                    <div class="p-4 text-center text-muted">Inbox is empty.</div>
                <?php else: foreach ($recent_inquiries as $inq): ?>
                    <a href="contact_us.php?action=view_single&id=<?= (int)$inq['id'] ?>" class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center text-decoration-none" style="border-color:var(--border-glass)!important">
                        <div>
                            <div class="fw-semibold text-white"><?= htmlspecialchars($inq['subject'] ?: 'General Inquiry') ?></div>
                            <small class="text-muted"><?= htmlspecialchars($inq['name']) ?> · <?= date('M j, Y', strtotime($inq['submitted_at'])) ?></small>
                        </div>
                        <i class="fas fa-chevron-right text-muted"></i>
                    </a>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('astraMetricsChart');
if (ctx) {
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [{
                label: 'Total Records',
                data: <?= json_encode($chartValues) ?>,
                backgroundColor: [
                    'rgba(99,102,241,.75)','rgba(14,165,233,.75)','rgba(16,185,129,.75)','rgba(245,158,11,.75)',
                    'rgba(139,92,246,.75)','rgba(236,72,153,.75)','rgba(20,184,166,.75)','rgba(244,63,94,.75)'
                ],
                borderRadius: 10,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,.06)' }, ticks: { color: '#94a3b8' } },
                x: { grid: { display: false }, ticks: { color: '#cbd5e1', font: { size: 11 } } }
            }
        }
    });
}
</script>

<?php require_once 'layout/footer.php'; ?>
