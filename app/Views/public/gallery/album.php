<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Page Header with Breadcrumb -->
<section class="page-header py-4 bg-light border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="h3 mb-1 fw-bold text-temple"><?= esc($album['name']) ?></h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('gallery') ?>">Gallery</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= esc($album['name']) ?></li>
                    </ol>
                </nav>
            </div>
            <div class="col-auto">
                <a href="<?= site_url('gallery') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Back to Gallery
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Flash Messages -->
<?= $this->include('partials/alerts') ?>

<section class="py-5">
    <div class="container">

        <!-- Album Description -->
        <?php if (! empty($album['description'])): ?>
        <p class="text-muted mb-4"><?= esc($album['description']) ?></p>
        <?php endif; ?>

        <?php if (empty($images)): ?>
        <div class="text-center py-5">
            <i class="bi bi-images text-muted" style="font-size: 4rem;"></i>
            <p class="text-muted mt-3">No images in this album yet.</p>
            <a href="<?= site_url('gallery') ?>" class="btn btn-outline-temple mt-2">
                <i class="bi bi-arrow-left me-1"></i>Back to Gallery
            </a>
        </div>
        <?php else: ?>

        <!-- Image / Video Grid (masonry-style) -->
        <div class="row g-3" id="gallery-grid">
            <?php foreach ($images as $item): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <?php if ($item['type'] === 'video'): ?>
                <!-- Video item -->
                <a href="<?= esc(base_url('uploads/gallery/' . $item['file_path'])) ?>"
                   class="glightbox gallery-item d-block position-relative overflow-hidden rounded shadow-sm"
                   data-gallery="album"
                   data-type="video"
                   data-title="<?= esc($item['caption'] ?? '') ?>">
                    <div class="gallery-thumb bg-dark d-flex align-items-center justify-content-center rounded"
                         style="height: 220px;">
                        <i class="bi bi-play-circle-fill text-white" style="font-size: 3rem;"></i>
                    </div>
                    <?php if (! empty($item['caption'])): ?>
                    <div class="gallery-caption position-absolute bottom-0 start-0 w-100 p-2 text-white small"
                         style="background: rgba(0,0,0,0.6);">
                        <?= esc($item['caption']) ?>
                    </div>
                    <?php endif; ?>
                </a>
                <?php else: ?>
                <!-- Image item -->
                <a href="<?= esc(base_url('uploads/gallery/' . $item['file_path'])) ?>"
                   class="glightbox gallery-item d-block position-relative overflow-hidden rounded shadow-sm"
                   data-gallery="album"
                   data-title="<?= esc($item['caption'] ?? '') ?>">
                    <img src="<?= esc(base_url('uploads/gallery/' . $item['file_path'])) ?>"
                         alt="<?= esc($item['caption'] ?? $album['name']) ?>"
                         class="gallery-thumb-img w-100 rounded"
                         loading="lazy"
                         style="height: 220px; object-fit: cover; transition: transform 0.3s ease;">
                    <?php if (! empty($item['caption'])): ?>
                    <div class="gallery-caption position-absolute bottom-0 start-0 w-100 p-2 text-white small"
                         style="background: rgba(0,0,0,0.6); opacity: 0; transition: opacity 0.3s ease;">
                        <?= esc($item['caption']) ?>
                    </div>
                    <?php endif; ?>
                </a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Image count -->
        <p class="text-muted small mt-4 text-end">
            <i class="bi bi-images me-1"></i><?= count($images) ?> item<?= count($images) !== 1 ? 's' : '' ?> in this album
        </p>

        <?php endif; ?>

        <!-- Back to Gallery -->
        <div class="mt-4">
            <a href="<?= site_url('gallery') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back to Gallery
            </a>
        </div>

    </div>
</section>

<style>
/* Hover zoom on gallery images */
.gallery-item:hover .gallery-thumb-img {
    transform: scale(1.05);
}

.gallery-item:hover .gallery-caption {
    opacity: 1 !important;
}

.gallery-item {
    cursor: pointer;
}
</style>

<script>
(function () {
    'use strict';

    // Initialise GLightbox for this album
    if (typeof GLightbox !== 'undefined') {
        GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
            autoplayVideos: true,
        });
    }
}());
</script>

<?= $this->endSection() ?>
