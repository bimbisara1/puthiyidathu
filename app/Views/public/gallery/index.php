<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header py-4 bg-light border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="h3 mb-1 fw-bold text-temple">Gallery</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Gallery</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Flash Messages -->
<?= $this->include('partials/alerts') ?>

<section class="py-5">
    <div class="container">

        <?php if (empty($albums)): ?>
        <div class="text-center py-5">
            <i class="bi bi-images text-muted" style="font-size: 4rem;"></i>
            <p class="text-muted mt-3">No albums available at the moment. Please check back later.</p>
        </div>
        <?php else: ?>

        <!-- Album Grid -->
        <div class="row g-4">
            <?php foreach ($albums as $album): ?>
            <div class="col-lg-4 col-md-6">
                <a href="<?= site_url('gallery/' . esc($album['slug'])) ?>"
                   class="text-decoration-none album-card-link">
                    <div class="card border-0 shadow-sm h-100 album-card">
                        <!-- Album Cover Image -->
                        <div class="album-cover-wrapper position-relative overflow-hidden">
                            <?php
                            $coverImage = ! empty($album['cover_image'])
                                ? base_url('uploads/gallery/' . esc($album['cover_image']))
                                : base_url('assets/images/placeholders/album-placeholder.jpg');
                            ?>
                            <img src="<?= $coverImage ?>"
                                 alt="<?= esc($album['name']) ?>"
                                 class="album-cover-img w-100"
                                 loading="lazy"
                                 style="height: 250px; object-fit: cover; transition: transform 0.3s ease;">
                            <!-- Overlay with image count -->
                            <div class="album-overlay position-absolute bottom-0 start-0 w-100 p-3 text-white"
                                 style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
                                <span class="badge bg-light text-dark">
                                    <i class="bi bi-images me-1"></i><?= (int) $album['image_count'] ?> Photos
                                </span>
                            </div>
                        </div>

                        <!-- Album Info -->
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-temple mb-2"><?= esc($album['name']) ?></h5>
                            <?php if (! empty($album['description'])): ?>
                            <p class="card-text text-muted small mb-0">
                                <?= esc(mb_substr($album['description'], 0, 100)) ?>
                                <?= mb_strlen($album['description']) > 100 ? '...' : '' ?>
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <?php endif; ?>

    </div>
</section>

<style>
/* Hover zoom effect on album cover */
.album-card:hover .album-cover-img {
    transform: scale(1.05);
}

.album-card {
    transition: box-shadow 0.3s ease;
}

.album-card:hover {
    box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
}

.album-card-link {
    color: inherit;
}

.album-card-link:hover {
    color: inherit;
}
</style>

<?= $this->endSection() ?>
