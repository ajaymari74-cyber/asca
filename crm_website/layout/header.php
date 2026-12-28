<?php
// layout/header.php — Modern 2026 ASTRA Public Portal Header
if (file_exists('includes/config.php')) {
    require_once 'includes/config.php';
}
$cur = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASCA — Association of Computer Application</title>
    <meta name="description" content="ASCA — Association of Computer Application, Government Arts and Science College, Palkulam.">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>assets/ASCA_logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css?v=2026.2">
</head>
<body class="astra-body">

<nav class="navbar navbar-expand-lg sticky-top astra-nav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>index.php">
            <img src="<?= BASE_URL ?>assets/ASCA_logo.png" alt="ASCA" class="nav-logo" onerror="this.style.display='none'">
            <div class="d-flex flex-column lh-1">
                <span class="fw-bold text-gradient" style="font-size:1.3rem;letter-spacing:.4px">ASCA</span>
                <span style="font-size:.58rem;letter-spacing:.12em;color:#94a3b8;text-transform:uppercase">Computer Application</span>
            </div>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
            <i class="fas fa-bars text-white fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                <li class="nav-item"><a class="nav-link <?= $cur === 'index.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link <?= $cur === 'announcements.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>announcements.php">Announcements</a></li>
                <li class="nav-item"><a class="nav-link <?= $cur === 'gallery.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>gallery.php">Gallery</a></li>
                <li class="nav-item"><a class="nav-link <?= $cur === 'partners.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>partners.php">Partners</a></li>
                <li class="nav-item"><a class="nav-link <?= $cur === 'contact.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>contact.php">Contact</a></li>
                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    <a class="btn btn-aurora btn-sm px-4 py-2 rounded-pill" href="<?= ADMIN_URL ?>index.php">
                        <i class="fas fa-shield-halved me-2"></i>CRM Console
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
