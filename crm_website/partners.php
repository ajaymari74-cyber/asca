<?php
// partners.php — Direct PDO query (fixes Hostinger loopback block!) + 2026 Glass UI
require_once 'includes/config.php';
require_once 'layout/header.php';

$partners_grouped = ['industry' => [], 'academic' => [], 'sponsor' => []];
try {
    $rows = $pdo->query("SELECT partner_id, name, logo_url, website_url, type FROM partners WHERE is_active = 1 ORDER BY display_order ASC, name ASC")->fetchAll();
    foreach ($rows as $row) {
        $type = isset($partners_grouped[$row['type']]) ? $row['type'] : 'industry';
        $partners_grouped[$type][] = $row;
    }
} catch (PDOException $e) {
    error_log('partners.php error: ' . $e->getMessage());
}

$titles = [
    'industry' => ['title' => 'Industry Partners', 'icon' => 'fa-building'],
    'academic' => ['title' => 'Academic Collaborators', 'icon' => 'fa-university'],
    'sponsor'  => ['title' => 'Sponsors & Supporters', 'icon' => 'fa-hand-holding-heart'],
];
?>
<div class="container py-5">
    <div class="text-center mb-5">
        <span class="hero-pill mb-3 d-inline-block">Collaborations</span>
        <h1 class="display-5 fw-bold text-white mb-2">Our Valued <span class="text-gradient">Partners</span></h1>
        <p class="text-muted mx-auto" style="max-width:600px">Organizations and academic institutions empowering ASCA students through training, placements, and innovation.</p>
    </div>

    <?php if (array_sum(array_map('count', $partners_grouped)) === 0): ?>
        <div class="glass-panel p-5 text-center">
            <i class="fas fa-handshake fa-3x text-primary opacity-50 mb-3"></i>
            <h5 class="text-white">No partners listed yet</h5>
            <p class="text-muted small mb-0">Add partners from the ASCA CRM Console to display them here.</p>
        </div>
    <?php else: foreach ($titles as $type => $meta): if (empty($partners_grouped[$type])) continue; ?>
        <div class="d-flex align-items-center gap-3 mt-5 mb-4">
            <h3 class="h4 fw-bold text-white mb-0"><i class="fas <?= $meta['icon'] ?> me-2 text-info"></i><?= $meta['title'] ?></h3>
            <div class="flex-grow-1" style="height:1px;background:rgba(255,255,255,.1)"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($partners_grouped[$type] as $p): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <a href="<?= htmlspecialchars($p['website_url'] ?: '#') ?>" <?= !empty($p['website_url']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?> class="text-decoration-none d-block h-100">
                    <div class="glass-panel p-4 text-center h-100 ann-card d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-center bg-white rounded-4 p-3 mb-3" style="height:90px">
                            <?php if (!empty($p['logo_url'])): ?>
                                <img src="<?= BASE_URL . htmlspecialchars($p['logo_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="max-height:64px;max-width:100%;object-fit:contain" onerror="this.style.display='none'">
                            <?php else: ?>
                                <i class="fas fa-building fa-2x text-primary"></i>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h6 class="fw-bold text-white mb-1"><?= htmlspecialchars($p['name']) ?></h6>
                            <span class="badge-custom bg-academic" style="font-size:.65rem;padding:.2rem .7rem">Visit <i class="fas fa-arrow-up-right-from-square ms-1"></i></span>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; endif; ?>
</div>
<?php require_once 'layout/footer.php'; ?>
