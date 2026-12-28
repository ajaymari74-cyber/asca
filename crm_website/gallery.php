<?php
// gallery.php — Modern 2026 ASCA Gallery with Photo/Video Filters & Full Media Controller
require_once 'includes/config.php';
require_once 'layout/header.php';

$gallery_items = [];
try {
    $gallery_items = $pdo->query("SELECT * FROM gallery ORDER BY academic_year DESC, uploaded_at DESC")->fetchAll();
} catch (PDOException $e) {
    error_log('gallery.php error: ' . $e->getMessage());
}

$years = array_values(array_unique(array_filter(array_column($gallery_items, 'academic_year'))));
rsort($years);
?>
<div class="container py-5">
    <div class="text-center mb-4">
        <span class="hero-pill mb-3 d-inline-block">Visual Archives</span>
        <h1 class="display-5 fw-bold text-white mb-2">ASCA <span class="text-gradient">Gallery</span></h1>
        <p class="text-muted mx-auto" style="max-width:600px">Event photos and videos from the Department of Computer Applications (BCA).</p>
    </div>

    <!-- Filter Controls -->
    <div class="glass-panel p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex gap-2 flex-wrap">
            <button class="btn btn-aurora btn-sm rounded-pill px-3 filter-type active" data-type="all">All Media</button>
            <button class="btn btn-outline-glow btn-sm rounded-pill px-3 filter-type" data-type="image"><i class="fas fa-image me-1"></i>Photos</button>
            <button class="btn btn-outline-glow btn-sm rounded-pill px-3 filter-type" data-type="video"><i class="fas fa-play-circle me-1"></i>Videos</button>
        </div>
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <select id="yearFilter" class="form-select form-select-sm bg-dark text-white border-secondary rounded-pill px-3" style="width:auto">
                <option value="all">All Years</option>
                <?php foreach ($years as $yr): ?>
                    <option value="<?= htmlspecialchars($yr) ?>"><?= htmlspecialchars($yr) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <?php if (empty($gallery_items)): ?>
        <div class="glass-panel p-5 text-center">
            <i class="fas fa-images fa-3x text-primary opacity-50 mb-3"></i>
            <h5 class="text-white">Gallery is empty</h5>
            <p class="text-muted small mb-0">Upload multiple photos or videos from CRM → Gallery.</p>
        </div>
    <?php else: ?>
        <div class="row g-4" id="galleryGrid">
            <?php foreach ($gallery_items as $item):
                $url = BASE_URL . ltrim($item['file_url'], '/');
                $type = $item['media_type'] === 'video' ? 'video' : 'image';
                $year = $item['academic_year'] ?? '';
                $caption = $item['caption'] ?: 'ASCA Moment';
                $thumb = !empty($item['thumbnail_url']) ? BASE_URL . ltrim($item['thumbnail_url'], '/') : '';
            ?>
            <div class="col-6 col-md-4 col-lg-3 gallery-card-item" data-type="<?= $type ?>" data-year="<?= htmlspecialchars($year) ?>">
                <div class="glass-panel overflow-hidden h-100 ann-card" style="cursor:pointer"
                     onclick="openMediaModal('<?= htmlspecialchars($url, ENT_QUOTES) ?>', '<?= $type ?>', '<?= htmlspecialchars($caption, ENT_QUOTES) ?>')">
                    <div class="position-relative" style="aspect-ratio:4/3;background:#0b1120;overflow:hidden">
                        <?php if ($type === 'image'): ?>
                            <img src="<?= htmlspecialchars($url) ?>" alt="<?= htmlspecialchars($caption) ?>" loading="lazy" style="width:100%;height:100%;object-fit:cover">
                        <?php else: ?>
                            <?php if ($thumb): ?>
                                <img src="<?= htmlspecialchars($thumb) ?>" alt="<?= htmlspecialchars($caption) ?>" style="width:100%;height:100%;object-fit:cover;opacity:.75">
                            <?php endif; ?>
                            <div class="position-absolute top-50 start-50 translate-middle d-flex align-items-center justify-content-center rounded-circle" style="width:52px;height:52px;background:rgba(15,23,42,.78);border:2px solid rgba(255,255,255,.5)">
                                <i class="fas fa-play text-white"></i>
                            </div>
                        <?php endif; ?>
                        <?php if ($year): ?>
                            <span class="position-absolute top-0 end-0 m-2 badge rounded-pill" style="background:rgba(15,23,42,.78);backdrop-filter:blur(8px);font-size:.65rem"><?= htmlspecialchars($year) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="p-3">
                        <div class="small fw-semibold text-white text-truncate"><?= htmlspecialchars($caption) ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Lightbox / Video Controller Modal -->
<div class="modal fade" id="ascaMediaModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content" style="background:#060914;border:1px solid rgba(255,255,255,.12);border-radius:20px;overflow:hidden">
      <div class="modal-header border-0">
        <h6 class="modal-title text-white fw-bold" id="ascaModalTitle">Media Viewer</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center p-2" id="ascaModalBody" style="min-height:260px;display:flex;align-items:center;justify-content:center;background:#000"></div>
    </div>
  </div>
</div>

<script>
let currentType = 'all';
function applyGalleryFilter() {
    const yr = document.getElementById('yearFilter')?.value || 'all';
    document.querySelectorAll('.gallery-card-item').forEach(el => {
        const okType = currentType === 'all' || el.dataset.type === currentType;
        const okYear = yr === 'all' || el.dataset.year === yr;
        el.style.display = (okType && okYear) ? '' : 'none';
    });
}
document.querySelectorAll('.filter-type').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-type').forEach(b => { b.classList.remove('btn-aurora'); b.classList.add('btn-outline-glow'); });
        btn.classList.remove('btn-outline-glow'); btn.classList.add('btn-aurora');
        currentType = btn.dataset.type;
        applyGalleryFilter();
    });
});
document.getElementById('yearFilter')?.addEventListener('change', applyGalleryFilter);

function openMediaModal(url, type, caption) {
    document.getElementById('ascaModalTitle').textContent = caption;
    const body = document.getElementById('ascaModalBody');
    if (type === 'video') {
        body.innerHTML = `<video src="${url}" controls autoplay playsinline style="width:100%;max-height:75vh;border-radius:12px;background:#000"></video>`;
    } else {
        body.innerHTML = `<img src="${url}" alt="${caption}" style="max-width:100%;max-height:78vh;border-radius:12px;object-fit:contain">`;
    }
    new bootstrap.Modal(document.getElementById('ascaMediaModal')).show();
}
document.getElementById('ascaMediaModal')?.addEventListener('hidden.bs.modal', () => {
    document.getElementById('ascaModalBody').innerHTML = '';
});
</script>
<?php require_once 'layout/footer.php'; ?>
