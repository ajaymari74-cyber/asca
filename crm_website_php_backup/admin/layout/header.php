<?php
// admin/layout/header.php — Modern 2026 ASTRA Command Center Sidebar & Topbar
$base_path = dirname(__DIR__, 2);
require_once $base_path . '/includes/config.php';
require_once $base_path . '/includes/auth.php';
require_once $base_path . '/includes/helpers.php';
requireAuth();
$current_page = basename($_SERVER['PHP_SELF']);

$nav_items = [
    'index.php'                 => ['icon' => 'fa-gauge-high',          'label' => 'Dashboard'],
    '__section_academics__'     => ['section' => 'Academics & App'],
    'questionbank.php'          => ['icon' => 'fa-book-open',           'label' => 'Question Bank (BCA)'],
    'activities.php'            => ['icon' => 'fa-calendar-check',      'label' => 'Activities'],
    'chief_guests.php'          => ['icon' => 'fa-user-tie',            'label' => 'Chief Guests'],
    'awards.php'                => ['icon' => 'fa-trophy',              'label' => 'Awards'],
    'placement_students.php'    => ['icon' => 'fa-graduation-cap',      'label' => 'Placements'],
    '__section_people__'        => ['section' => 'People'],
    'master.php'                => ['icon' => 'fa-users',               'label' => 'Master Members'],
    'mentors.php'               => ['icon' => 'fa-chalkboard-user',     'label' => 'Association Mentors'],
    'committees.php'            => ['icon' => 'fa-layer-group',         'label' => 'Committees'],
    'committee_members.php'     => ['icon' => 'fa-user-shield',         'label' => 'Committee Members'],
    '__section_content__'       => ['section' => 'Portal & Content'],
    'announcements.php'         => ['icon' => 'fa-bullhorn',            'label' => 'Announcements'],
    'marquee_announcements.php' => ['icon' => 'fa-wave-square',         'label' => 'Ticker (Marquee)'],
    'intromedia.php'            => ['icon' => 'fa-photo-film',          'label' => 'Intro Slider'],
    'gallery.php'               => ['icon' => 'fa-images',              'label' => 'Gallery'],
    'partners.php'              => ['icon' => 'fa-handshake',           'label' => 'Partners'],
    'testimonials.php'          => ['icon' => 'fa-comment-dots',        'label' => 'Testimonials'],
    'contact_us.php'            => ['icon' => 'fa-envelope',            'label' => 'Contact Inbox'],
    '__section_system__'        => ['section' => 'System'],
    'settings.php'              => ['icon' => 'fa-sliders',             'label' => 'App Settings & Social'],
    'logos.php'                 => ['icon' => 'fa-swatchbook',          'label' => 'Brand Logos (v1–v3)'],
    'users.php'                 => ['icon' => 'fa-user-lock',           'label' => 'Admin Users'],
];
$username_initials = strtoupper(substr($_SESSION['username'] ?? 'A', 0, 2));
$page_label = $current_page === 'index.php' ? 'Command Center' : ucwords(str_replace(['_', '.php'], [' ', ''], $current_page));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_label) ?> | ASCA CRM</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>assets/ASCA_logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="<?= ADMIN_URL ?>css/style.css?v=2026.2">
</head>
<body>
<canvas id="particles-canvas"></canvas>

<div id="wrapper">
    <nav id="sidebar-wrapper" role="navigation" aria-label="Main navigation">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <img src="<?= BASE_URL . htmlspecialchars(getSetting($pdo, 'main_logo_url', 'assets/ASCA_logo.png')) ?>" alt="ASCA" style="width:32px;height:32px;border-radius:9px;object-fit:cover" onerror="this.src='<?= BASE_URL ?>assets/ASCA_logo.png'">
            </div>
            <div class="sidebar-brand-text">
                <span class="sidebar-brand-name">ASCA CRM</span>
                <span class="sidebar-brand-sub">Association Portal</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <?php foreach ($nav_items as $page => $item): ?>
                <?php if (isset($item['section'])): ?>
                    <div class="sidebar-section-label"><?= $item['section'] ?></div>
                <?php else: ?>
                    <a href="<?= ADMIN_URL . $page ?>"
                       class="sidebar-link ripple <?= $current_page === $page ? 'active' : '' ?>">
                        <i class="fas <?= $item['icon'] ?> sidebar-icon"></i>
                        <span><?= $item['label'] ?></span>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-footer">
            <a href="<?= BASE_URL ?>index.php" target="_blank" style="color:var(--accent-2);margin-bottom:.6rem">
                <i class="fas fa-arrow-up-right-from-square"></i><span>Public Portal</span>
            </a>
            <a href="<?= ADMIN_URL ?>logout.php" class="ripple">
                <i class="fas fa-right-from-bracket"></i><span>Logout</span>
            </a>
        </div>
    </nav>

    <div id="sidebar-overlay"></div>

    <div id="page-content-wrapper">
        <header class="admin-topbar">
            <div class="topbar-left">
                <button id="menu-toggle" class="ripple" aria-label="Toggle sidebar"><i class="fas fa-bars"></i></button>
                <span class="topbar-title"><?= htmlspecialchars($page_label) ?></span>
                <span class="sync-pill d-none d-md-inline-flex"><span class="sync-dot"></span>Live DB Synced</span>
            </div>
            <div class="topbar-right">
                <div class="topbar-clock d-none d-sm-flex" id="live-clock">
                    <i class="fas fa-clock"></i><span id="clock-time">--:--:--</span>
                </div>
                <div class="topbar-dropdown" id="user-dropdown">
                    <div class="topbar-user ripple" onclick="this.closest('.topbar-dropdown').classList.toggle('open')">
                        <div class="topbar-avatar"><?= $username_initials ?></div>
                        <span class="d-none d-sm-inline"><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></span>
                        <i class="fas fa-chevron-down" style="font-size:.6rem"></i>
                    </div>
                    <div class="topbar-dropdown-menu">
                        <a href="<?= ADMIN_URL ?>settings.php" class="topbar-dropdown-item"><i class="fas fa-sliders"></i> App Settings</a>
                        <div class="topbar-dropdown-divider"></div>
                        <a href="<?= ADMIN_URL ?>logout.php" class="topbar-dropdown-item danger"><i class="fas fa-right-from-bracket"></i> Logout</a>
                    </div>
                </div>
            </div>
        </header>
        <main class="content-area">
