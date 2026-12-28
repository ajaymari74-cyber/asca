<?php
// public_html/gallery.php
require_once 'includes/config.php';
require_once 'layout/header.php';

// Simulate API consumption for public media access
$gallery_url = BASE_URL . 'api/gallery_api.php';
$gallery_json = @file_get_contents($gallery_url);
$gallery_data = json_decode($gallery_json, true);
$gallery_items = $gallery_data['data'] ?? []; // Assumes API returns [{file_url: FULL_URL, ...}]

// Group items by academic year for display
$grouped_items = [];
foreach ($gallery_items as $item) {
    $year = $item['academic_year'] ?? 'Unknown Year';
    $grouped_items[$year][] = $item;
}
krsort($grouped_items); 
$sorted_years = array_keys($grouped_items);

?>
<div class="container py-5">
    <h1 class="text-center display-4 mb-3 text-success">Astra Association Gallery</h1>
    <p class="lead text-center mb-5 text-muted">A visual journey through our events, achievements, and milestones.</p>

    <div class="d-flex flex-wrap justify-content-center mb-5 p-3 bg-light rounded shadow-sm">
        <span class="fw-bold me-3 pt-2 text-primary">View by Year:</span>
        <a href="#all-media" class="btn btn-sm btn-outline-primary me-2 mb-2">All Media</a>
        <?php foreach ($sorted_years as $year): ?>
            <a href="#year-<?= htmlspecialchars($year) ?>" class="btn btn-sm btn-outline-primary me-2 mb-2"><?= htmlspecialchars($year) ?></a>
        <?php endforeach; ?>
    </div>
    
    <div id="all-media">
    <?php if (empty($gallery_items)): ?>
        <div class="alert alert-warning text-center">No gallery media available yet.</div>
    <?php else: ?>
        <?php foreach ($grouped_items as $year => $items): ?>
            <div id="year-<?= htmlspecialchars($year) ?>" class="mt-5 pt-3 border-bottom mb-4">
                <h2 class="text-secondary"><i class="fas fa-calendar-alt me-2"></i><?= htmlspecialchars($year) ?></h2>
            </div>
            <div class="row g-4 mb-5">
                <?php foreach ($items as $item): ?>
                    <div class="col-6 col-sm-6 col-md-4 col-lg-3">
                        <div class="card card-hover shadow-sm border-0 h-100">
                            <div class="ratio ratio-4x3 overflow-hidden">
                                <?php if (($item['file_type'] ?? 'image') === 'image'): ?>
                                    <img src="<?= htmlspecialchars($item['file_url'] ?? '') ?>" class="card-img-top object-fit-cover" alt="<?= htmlspecialchars($item['caption'] ?? 'Media Item') ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-content-center bg-dark text-white" style="height: 100%;">
                                        <i class="fas fa-video fa-3x"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body p-3">
                                <p class="card-title fw-bold mb-0"><?= htmlspecialchars($item['caption'] ?? 'Media Item') ?></p>
                            </div>
                            <div class="card-footer bg-white border-0 p-3 pt-0">
                                <button type="button" class="btn btn-outline-primary btn-sm w-100" 
                                    data-bs-toggle="modal" data-bs-target="#mediaModal" 
                                    data-file-url="<?= htmlspecialchars($item['file_url'] ?? '') ?>" 
                                    data-file-type="<?= htmlspecialchars($item['file_type'] ?? 'image') ?>" 
                                    data-caption="<?= htmlspecialchars($item['caption'] ?? '') ?>">
                                    View Media
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>

<div class="modal fade" id="mediaModal" tabindex="-1" aria-labelledby="mediaModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content bg-dark">
      <div class="modal-header border-0">
        <h5 class="modal-title text-white" id="mediaModalLabel">Media Viewer</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center p-0">
        </div>
      <div class="modal-footer justify-content-start border-0">
        <p id="mediaCaption" class="text-white-50 m-0"></p>
      </div>
    </div>
  </div>
</div>

<?php
require_once 'layout/footer.php';
?>