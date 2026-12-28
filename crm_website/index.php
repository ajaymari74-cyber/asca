<?php
// index.php — Modern 2026 ASTRA Public Portal
require_once 'includes/config.php';
require_once 'includes/helpers.php';
require_once 'layout/header.php';

try {
    $intro_media = $pdo->query("SELECT * FROM intro_media_slider WHERE is_active = 1 ORDER BY display_order ASC LIMIT 6")->fetchAll();
} catch (PDOException $e) { $intro_media = []; }

try {
    $announcements = $pdo->query("SELECT * FROM announcements WHERE is_active = 1 ORDER BY posted_date DESC, announcement_id DESC LIMIT 4")->fetchAll();
} catch (PDOException $e) { $announcements = []; }

try {
    $marquees = $pdo->query("SELECT text_content FROM marquee_announcements WHERE is_active = 1 ORDER BY display_priority ASC, created_at DESC")->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) { $marquees = []; }

$stat_placements = getMetricCount('placements', $pdo);
$stat_members    = getMetricCount('master', $pdo);
$stat_activities = getMetricCount('activities', $pdo);
$stat_papers     = getMetricCount('question_papers', $pdo);

$tagline = getSetting($pdo, 'app_tagline', 'Association of Computer Application');
$about   = getSetting($pdo, 'about_astra_p1', 'Connecting BCA students, alumni, and faculty through innovation, research, technical events, and placement excellence.');
$main_logo = getSetting($pdo, 'main_logo_url', 'assets/ASCA_logo.png');
?>

<?php if (!empty($marquees)): ?>
<div class="ticker-strip">
    <div class="container d-flex align-items-center gap-3">
        <span class="ticker-badge"><i class="fas fa-bolt me-1"></i>LIVE</span>
        <div class="ticker-track">
            <div class="ticker-inner">
                <?php foreach ($marquees as $msg): ?>
                    <span class="mx-4"><?= htmlspecialchars($msg) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-glow hero-glow-1"></div>
    <div class="hero-glow hero-glow-2"></div>
    <div class="container position-relative">
        <div class="row align-items-center g-5 py-5">
            <div class="col-lg-7">
                <span class="hero-pill mb-3 d-inline-flex align-items-center gap-2">
                    <span class="sync-dot-light"></span> Government Arts &amp; Science College, Palkulam
                </span>
                <h1 class="hero-title mb-3">
                    Building Future <span class="text-gradient">Tech Leaders</span> Together
                </h1>
                <p class="hero-subtitle mb-4"><?= htmlspecialchars($tagline) ?> — <?= htmlspecialchars($about) ?></p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="announcements.php" class="btn btn-aurora btn-lg px-4 rounded-pill">
                        <i class="fas fa-bullhorn me-2"></i>Latest Updates
                    </a>
                    <a href="gallery.php" class="btn btn-outline-glow btn-lg px-4 rounded-pill">
                        <i class="fas fa-images me-2"></i>Explore Gallery
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="glass-panel p-3 overflow-hidden">
                    <?php if (!empty($intro_media) && $intro_media[0]['media_type'] === 'image'): ?>
                        <img src="<?= BASE_URL . htmlspecialchars($intro_media[0]['media_url']) ?>" alt="ASTRA Highlight" class="w-100 rounded-4" style="height:310px;object-fit:cover">
                    <?php else: ?>
                        <div class="hero-visual-card rounded-4 d-flex flex-column align-items-center justify-content-center text-center p-5">
                            <img src="<?= BASE_URL . htmlspecialchars($main_logo) ?>" alt="ASCA Logo" style="width:120px;height:120px;object-fit:contain;margin-bottom:1rem;border-radius:20px;filter:drop-shadow(0 0 28px rgba(99,102,241,.6))" onerror="this.src='<?= BASE_URL ?>assets/ASCA_logo.png'">
                            <h3 class="fw-bold text-white mb-1">ASCA</h3>
                            <p class="text-white-50 small mb-0">Association of Computer Application</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Live Stats Bento -->
<section class="container" style="margin-top:-24px;position:relative;z-index:5">
    <div class="row g-3 g-md-4">
        <div class="col-6 col-md-3">
            <div class="stat-bento">
                <div class="stat-icon bg-indigo-soft"><i class="fas fa-users"></i></div>
                <div class="stat-num counter-up" data-target="<?= $stat_members ?>">0</div>
                <div class="stat-lbl">Active Members</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-bento">
                <div class="stat-icon bg-cyan-soft"><i class="fas fa-briefcase"></i></div>
                <div class="stat-num counter-up" data-target="<?= $stat_placements ?>">0</div>
                <div class="stat-lbl">Placements</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-bento">
                <div class="stat-icon bg-emerald-soft"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-num counter-up" data-target="<?= $stat_activities ?>">0</div>
                <div class="stat-lbl">Events Hosted</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-bento">
                <div class="stat-icon bg-pink-soft"><i class="fas fa-book-open"></i></div>
                <div class="stat-num counter-up" data-target="<?= $stat_papers ?>">0</div>
                <div class="stat-lbl">Question Papers</div>
            </div>
        </div>
    </div>
</section>

<!-- Announcements & Quick Hub -->
<section class="container my-5 py-4">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h3 fw-bold text-white mb-1">Latest Announcements</h2>
                    <p class="text-muted small mb-0">Synced directly from the ASCA CRM Console</p>
                </div>
                <a href="announcements.php" class="btn btn-outline-glow btn-sm rounded-pill px-3">View All <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <?php if (!empty($announcements)): ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($announcements as $ann): ?>
                        <div class="glass-panel p-4 ann-card">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge-custom bg-<?= strtolower($ann['category']) ?>"><?= htmlspecialchars($ann['category']) ?></span>
                                <small class="text-muted"><i class="far fa-clock me-1"></i><?= $ann['posted_date'] ? date('M j, Y', strtotime($ann['posted_date'])) : 'Latest' ?></small>
                            </div>
                            <h3 class="h5 fw-bold text-white mb-2"><?= htmlspecialchars($ann['title']) ?></h3>
                            <p class="text-secondary small mb-0"><?= nl2br(htmlspecialchars($ann['description'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="glass-panel p-5 text-center">
                    <i class="fas fa-bullhorn fa-2x text-primary mb-3 opacity-50"></i>
                    <h5 class="text-white">All Quiet For Now</h5>
                    <p class="text-muted small mb-0">New notices posted in the CRM will appear here and in the mobile app instantly.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="glass-panel p-4 mb-4">
                <h5 class="fw-bold text-white mb-3"><i class="fas fa-compass me-2 text-info"></i>Quick Access</h5>
                <div class="d-flex flex-column gap-2">
                    <a href="gallery.php" class="quick-portal-link"><i class="fas fa-images text-info"></i><div><strong>Photo Gallery</strong><span>Department moments</span></div><i class="fas fa-chevron-right ms-auto opacity-50"></i></a>
                    <a href="partners.php" class="quick-portal-link"><i class="fas fa-handshake text-success"></i><div><strong>Our Partners</strong><span>Academic &amp; IT recruiters</span></div><i class="fas fa-chevron-right ms-auto opacity-50"></i></a>
                    <a href="contact.php" class="quick-portal-link"><i class="fas fa-paper-plane text-danger"></i><div><strong>Contact Desk</strong><span>Send us a message</span></div><i class="fas fa-chevron-right ms-auto opacity-50"></i></a>
                </div>
            </div>

            <div class="glass-panel p-4 text-center cta-panel">
                <i class="fas fa-shield-halved fa-2x text-white mb-3"></i>
                <h5 class="fw-bold text-white mb-2">ASCA Admin CRM</h5>
                <p class="text-white-50 small mb-3">Manage students, placements, BCA question papers, notices &amp; mobile app content.</p>
                <a href="<?= ADMIN_URL ?>login.php" class="btn btn-aurora w-100 rounded-pill">Open CRM Console</a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.counter-up').forEach(el => {
        const target = parseInt(el.dataset.target || '0', 10);
        if (target <= 0) { el.textContent = '0'; return; }
        let cur = 0;
        const step = Math.max(1, Math.ceil(target / 35));
        const timer = setInterval(() => {
            cur += step;
            if (cur >= target) { el.textContent = target; clearInterval(timer); }
            else { el.textContent = cur; }
        }, 24);
    });
});
</script>

<?php require_once 'layout/footer.php'; ?>
