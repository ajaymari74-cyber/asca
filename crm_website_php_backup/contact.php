<?php
// contact.php — 2026 Glass Contact Desk (Direct PDO + App Settings)
require_once 'includes/config.php';
require_once 'includes/helpers.php';
require_once 'layout/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $mobile  = trim($_POST['mobile'] ?? '');
    $reason  = trim($_POST['batch'] ?? 'General');
    if ($reason === 'Other' && !empty($_POST['other_batch'])) $reason = trim($_POST['other_batch']);
    $subject = trim($_POST['subject'] ?? 'Website Inquiry');
    $body    = trim($_POST['message'] ?? '');

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $body) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, mobile, reason_type, subject, message) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $mobile, $reason, $subject, $body]);
            $message = "<div class='alert alert-success border-0 rounded-4' style='background:rgba(16,185,129,.18);color:#6ee7b7'><i class='fas fa-check-circle me-2'></i>Thank you! Your message has been received by the ASCA team.</div>";
            $_POST = [];
        } catch (PDOException $e) {
            error_log('contact.php error: ' . $e->getMessage());
            $message = "<div class='alert alert-danger border-0 rounded-4' style='background:rgba(244,63,94,.18);color:#fda4af'><i class='fas fa-triangle-exclamation me-2'></i>Unable to submit message right now. Please try again later.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger border-0 rounded-4' style='background:rgba(244,63,94,.18);color:#fda4af'><i class='fas fa-circle-info me-2'></i>Please enter a valid name, email address, and message.</div>";
    }
}

$address = getSetting($pdo, 'college_address', 'Government Arts and Science College, Palkulam, Kanyakumari - 629401.');
$phone   = getSetting($pdo, 'college_phone', '04652-263507');
$email_info = getSetting($pdo, 'college_email', 'gasckk01@gmail.com');
?>
<div class="container py-5">
    <div class="text-center mb-5">
        <span class="hero-pill mb-3 d-inline-block">Get In Touch</span>
        <h1 class="display-5 fw-bold text-white mb-2">Contact <span class="text-gradient">ASCA</span></h1>
        <p class="text-muted mx-auto" style="max-width:600px">Questions about events, login access, placements, or the BCA Question Bank? Message us directly.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-lg-7">
            <?= $message ?>
            <div class="glass-panel p-4 p-md-5">
                <form action="contact.php" method="POST" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-semibold">Full Name *</label>
                        <input type="text" class="form-control bg-dark text-white border-secondary rounded-3" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-semibold">Email Address *</label>
                        <input type="email" class="form-control bg-dark text-white border-secondary rounded-3" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-semibold">Mobile Number</label>
                        <input type="tel" class="form-control bg-dark text-white border-secondary rounded-3" name="mobile" value="<?= htmlspecialchars($_POST['mobile'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-semibold">Affiliation</label>
                        <select name="batch" class="form-select bg-dark text-white border-secondary rounded-3">
                            <option value="Current Student">Current Student (BCA)</option>
                            <option value="Alumni">Alumni</option>
                            <option value="Faculty">Faculty</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-light small fw-semibold">Subject *</label>
                        <input type="text" class="form-control bg-dark text-white border-secondary rounded-3" name="subject" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-light small fw-semibold">Message *</label>
                        <textarea class="form-control bg-dark text-white border-secondary rounded-3" name="message" rows="4" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                    </div>
                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-aurora btn-lg w-100 rounded-pill"><i class="fas fa-paper-plane me-2"></i>Send Message</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-panel p-4 h-100 d-flex flex-column gap-4">
                <h5 class="fw-bold text-white mb-0">Campus Desk</h5>
                <div class="d-flex gap-3">
                    <div class="stat-icon bg-indigo-soft mb-0 flex-shrink-0"><i class="fas fa-location-dot"></i></div>
                    <div><strong class="text-white d-block small">Address</strong><span class="text-muted small"><?= htmlspecialchars($address) ?></span></div>
                </div>
                <div class="d-flex gap-3">
                    <div class="stat-icon bg-cyan-soft mb-0 flex-shrink-0"><i class="fas fa-phone"></i></div>
                    <div><strong class="text-white d-block small">Phone</strong><span class="text-muted small"><?= htmlspecialchars($phone) ?></span></div>
                </div>
                <div class="d-flex gap-3">
                    <div class="stat-icon bg-emerald-soft mb-0 flex-shrink-0"><i class="fas fa-envelope"></i></div>
                    <div><strong class="text-white d-block small">Email</strong><span class="text-muted small"><?= htmlspecialchars($email_info) ?></span></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'layout/footer.php'; ?>
