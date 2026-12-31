<?php
// announcements.php — 2026 Glass Announcements Page
require_once 'includes/config.php';
require_once 'layout/header.php';

$announcements = [];
try {
    $announcements = $pdo->query("SELECT * FROM announcements WHERE is_active = 1 ORDER BY posted_date DESC, announcement_id DESC")->fetchAll();
} catch (PDOException $e) {
    error_log('announcements.php error: ' . $e->getMessage());
}
?>
<div class="container py-5">
    <div class="text-center mb-5">
        <span class="hero-pill mb-3 d-inline-block">Live Notices</span>
        <h1 class="display-5 fw-bold text-white mb-2">ASCA <span class="text-gradient">Announcements</span></h1>
        <p class="text-muted mx-auto" style="max-width:600px">Latest department notices, events, academic updates, and career opportunities.</p>
    </div>

    <?php if (empty($announcements)): ?>
        <div class="glass-panel p-5 text-center">
            <i class="fas fa-bullhorn fa-3x text-primary opacity-50 mb-3"></i>
            <h5 class="text-white">No announcements posted yet</h5>
            <p class="text-muted small mb-0">Notices published from ASCA CRM appear here and in the mobile app instantly.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($announcements as $ann): ?>
            <div class="col-md-6">
                <div class="glass-panel p-4 h-100 ann-card d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge-custom bg-<?= strtolower(htmlspecialchars($ann['category'] ?? 'event')) ?>"><?= htmlspecialchars($ann['category'] ?? 'Notice') ?></span>
                        <small class="text-muted"><i class="far fa-clock me-1"></i><?= $ann['posted_date'] ? date('M j, Y', strtotime($ann['posted_date'])) : 'Latest' ?></small>
                    </div>
                    <h4 class="h5 fw-bold text-white mb-2"><?= htmlspecialchars($ann['title']) ?></h4>
                    <p class="text-secondary small mb-0 flex-grow-1"><?= nl2br(htmlspecialchars($ann['description'])) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require_once 'layout/footer.php'; ?>
