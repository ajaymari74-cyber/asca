<?php // layout/footer.php ?>
</main>
<footer class="mt-5 pt-5 pb-4" style="border-top:1px solid rgba(255,255,255,.08);background:rgba(4,6,14,.9)">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h5 class="fw-bold text-gradient mb-2">ASCA — Association of Computer Application</h5>
                <p class="text-muted small mb-2">Department of Computer Applications (BCA), Government Arts and Science College, Palkulam, Kanyakumari.</p>
                <p class="text-muted small mb-0"><?= date('Y') ?> &copy; All Rights Reserved. | Designed &amp; Developed By Web-Team, GASCKK</p>
            </div>
            <div class="col-md-3">
                <h6 class="text-white fw-bold mb-3">Quick Links</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    <li><a href="<?= BASE_URL ?>index.php" class="text-muted text-decoration-none">Home</a></li>
                    <li><a href="<?= BASE_URL ?>announcements.php" class="text-muted text-decoration-none">Announcements</a></li>
                    <li><a href="<?= BASE_URL ?>gallery.php" class="text-muted text-decoration-none">Gallery</a></li>
                    <li><a href="<?= BASE_URL ?>partners.php" class="text-muted text-decoration-none">Partners</a></li>
                    <li><a href="<?= BASE_URL ?>contact.php" class="text-muted text-decoration-none">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="text-white fw-bold mb-3">Administration</h6>
                <p class="text-muted small">Update events, placements, gallery, BCA question papers, and announcements in real time.</p>
                <a href="<?= ADMIN_URL ?>login.php" class="btn btn-outline-glow btn-sm rounded-pill px-3"><i class="fas fa-lock me-2"></i>CRM Login</a>
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
