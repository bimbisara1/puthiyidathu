<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/alerts') ?>

<!-- =====================================================================
     HERO SLIDER
     ===================================================================== -->
<section class="hero-slider" aria-label="Temple hero banner">
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">

            <!-- Slide 1 -->
            <div class="swiper-slide hero-slide">
                <div class="hero-slide-bg" style="background-image: url('<?= base_url('assets/images/hero/slide-1.jpg') ?>');">
                    <!-- Mandala SVG pattern overlay -->
                    <div class="hero-mandala-overlay" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" class="mandala-svg">
                            <circle cx="100" cy="100" r="90" fill="none" stroke="rgba(255,255,255,0.08)" stroke-width="1"/>
                            <circle cx="100" cy="100" r="70" fill="none" stroke="rgba(255,255,255,0.06)" stroke-width="1"/>
                            <circle cx="100" cy="100" r="50" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/>
                            <circle cx="100" cy="100" r="30" fill="none" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                            <line x1="100" y1="10" x2="100" y2="190" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                            <line x1="10" y1="100" x2="190" y2="100" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                            <line x1="27" y1="27" x2="173" y2="173" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                            <line x1="173" y1="27" x2="27" y2="173" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                        </svg>
                    </div>
                    <!-- Gradient overlay -->
                    <div class="hero-gradient-overlay" style="background: linear-gradient(135deg, rgba(123,30,30,0.85), rgba(201,106,43,0.75));"></div>
                </div>
                <div class="hero-content text-center text-white">
                    <h1 class="hero-temple-name" style="font-family: 'Cinzel', serif;" data-animate="fade-up">
                        Puthiyidathu Maha Ganapathi Kshethram
                    </h1>
                    <p class="hero-tagline" data-animate="fade-up">
                        A sacred abode of Lord Ganapathi — blessings, devotion, and divine grace
                    </p>
                    <div class="hero-cta-buttons mt-4" data-animate="fade-up">
                        <a href="<?= site_url('vazhipads') ?>" class="btn btn-warning btn-lg me-3 fw-semibold">
                            <i class="bi bi-flower1 me-2"></i>Book Vazhipad
                        </a>
                        <a href="<?= site_url('donate') ?>" class="btn btn-outline-light btn-lg fw-semibold">
                            <i class="bi bi-heart me-2"></i>Make Donation
                        </a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide hero-slide">
                <div class="hero-slide-bg" style="background-image: url('<?= base_url('assets/images/hero/slide-2.jpg') ?>');">
                    <div class="hero-mandala-overlay" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" class="mandala-svg">
                            <circle cx="100" cy="100" r="90" fill="none" stroke="rgba(255,255,255,0.08)" stroke-width="1"/>
                            <circle cx="100" cy="100" r="70" fill="none" stroke="rgba(255,255,255,0.06)" stroke-width="1"/>
                            <circle cx="100" cy="100" r="50" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/>
                            <circle cx="100" cy="100" r="30" fill="none" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                            <line x1="100" y1="10" x2="100" y2="190" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                            <line x1="10" y1="100" x2="190" y2="100" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                            <line x1="27" y1="27" x2="173" y2="173" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                            <line x1="173" y1="27" x2="27" y2="173" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                        </svg>
                    </div>
                    <div class="hero-gradient-overlay" style="background: linear-gradient(135deg, rgba(123,30,30,0.85), rgba(201,106,43,0.75));"></div>
                </div>
                <div class="hero-content text-center text-white">
                    <h2 class="hero-temple-name" style="font-family: 'Cinzel', serif;" data-animate="fade-up">
                        Divine Blessings Await You
                    </h2>
                    <p class="hero-tagline" data-animate="fade-up">
                        Participate in sacred rituals and experience the divine presence of Lord Ganapathi
                    </p>
                    <div class="hero-cta-buttons mt-4" data-animate="fade-up">
                        <a href="<?= site_url('vazhipads') ?>" class="btn btn-warning btn-lg me-3 fw-semibold">
                            <i class="bi bi-flower1 me-2"></i>Book Vazhipad
                        </a>
                        <a href="<?= site_url('donate') ?>" class="btn btn-outline-light btn-lg fw-semibold">
                            <i class="bi bi-heart me-2"></i>Make Donation
                        </a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="swiper-slide hero-slide">
                <div class="hero-slide-bg" style="background-image: url('<?= base_url('assets/images/hero/slide-3.jpg') ?>');">
                    <div class="hero-mandala-overlay" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" class="mandala-svg">
                            <circle cx="100" cy="100" r="90" fill="none" stroke="rgba(255,255,255,0.08)" stroke-width="1"/>
                            <circle cx="100" cy="100" r="70" fill="none" stroke="rgba(255,255,255,0.06)" stroke-width="1"/>
                            <circle cx="100" cy="100" r="50" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/>
                            <circle cx="100" cy="100" r="30" fill="none" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                            <line x1="100" y1="10" x2="100" y2="190" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                            <line x1="10" y1="100" x2="190" y2="100" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                            <line x1="27" y1="27" x2="173" y2="173" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                            <line x1="173" y1="27" x2="27" y2="173" stroke="rgba(255,255,255,0.04)" stroke-width="1"/>
                        </svg>
                    </div>
                    <div class="hero-gradient-overlay" style="background: linear-gradient(135deg, rgba(123,30,30,0.85), rgba(201,106,43,0.75));"></div>
                </div>
                <div class="hero-content text-center text-white">
                    <h2 class="hero-temple-name" style="font-family: 'Cinzel', serif;" data-animate="fade-up">
                        Tradition &amp; Devotion
                    </h2>
                    <p class="hero-tagline" data-animate="fade-up">
                        Centuries of tradition, faith, and community — join us in worship
                    </p>
                    <div class="hero-cta-buttons mt-4" data-animate="fade-up">
                        <a href="<?= site_url('vazhipads') ?>" class="btn btn-warning btn-lg me-3 fw-semibold">
                            <i class="bi bi-flower1 me-2"></i>Book Vazhipad
                        </a>
                        <a href="<?= site_url('donate') ?>" class="btn btn-outline-light btn-lg fw-semibold">
                            <i class="bi bi-heart me-2"></i>Make Donation
                        </a>
                    </div>
                </div>
            </div>

        </div><!-- /.swiper-wrapper -->

        <!-- Navigation -->
        <div class="swiper-button-next" aria-label="Next slide"></div>
        <div class="swiper-button-prev" aria-label="Previous slide"></div>
        <div class="swiper-pagination" aria-label="Slide indicators"></div>
    </div>
</section>

<!-- =====================================================================
     TEMPLE INTRO SECTION
     ===================================================================== -->
<section class="temple-intro-section py-5 bg-light">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6" data-animate="fade-up">
                <span class="section-label text-warning fw-semibold text-uppercase letter-spacing-2">Welcome</span>
                <h2 class="section-title mt-2" style="font-family: 'Cinzel', serif; color: #7B1E1E;">
                    Puthiyidathu Maha Ganapathi Kshethram
                </h2>
                <p class="lead text-muted mt-3">
                    Nestled in the heart of Kerala, Puthiyidathu Maha Ganapathi Kshethram is a revered Hindu temple
                    dedicated to Lord Ganapathi — the remover of obstacles and the bestower of wisdom and prosperity.
                </p>
                <p class="text-muted">
                    The temple welcomes devotees from all walks of life to participate in daily poojas, special
                    vazhipads, and seasonal festivals. Our mission is to preserve the sacred traditions of Kerala
                    Hindu worship while making temple services accessible to devotees near and far.
                </p>
                <a href="<?= site_url('about') ?>" class="btn btn-outline-danger mt-3">
                    Learn More About Us <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
            <div class="col-lg-6" data-animate="fade-up">
                <div class="ratio ratio-4x3 rounded-3 overflow-hidden shadow">
                    <img src="<?= base_url('assets/images/temple-intro.jpg') ?>"
                         alt="<?= esc(temple_setting('temple_name', 'Puthiyidathu Maha Ganapathi Kshethram')) ?>"
                         class="object-fit-cover"
                         loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     ABOUT / HISTORY SECTION
     ===================================================================== -->
<section class="about-section py-5">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-animate="fade-up">
                <span class="section-label text-warning fw-semibold text-uppercase letter-spacing-2">Our Heritage</span>
                <h2 class="section-title mt-2" style="font-family: 'Cinzel', serif; color: #7B1E1E;">
                    Temple History &amp; Tradition
                </h2>
                <p class="text-muted mt-3">
                    Rooted in centuries of devotion, the temple stands as a beacon of faith and cultural heritage
                    for the local community and devotees across Kerala.
                </p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-animate="fade-up">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="card-icon mb-3">
                        <i class="bi bi-building fs-1" style="color: #C96A2B;"></i>
                    </div>
                    <h5 class="card-title fw-bold" style="color: #7B1E1E;">Ancient Origins</h5>
                    <p class="card-text text-muted">
                        The temple traces its origins to ancient Kerala, built in the traditional Kerala style of
                        temple architecture with intricate wood carvings and sacred murals.
                    </p>
                </div>
            </div>
            <div class="col-md-4" data-animate="fade-up">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="card-icon mb-3">
                        <i class="bi bi-people fs-1" style="color: #C96A2B;"></i>
                    </div>
                    <h5 class="card-title fw-bold" style="color: #7B1E1E;">Community &amp; Faith</h5>
                    <p class="card-text text-muted">
                        Thousands of devotees visit the temple each year, participating in daily rituals, annual
                        festivals, and special poojas that strengthen community bonds.
                    </p>
                </div>
            </div>
            <div class="col-md-4" data-animate="fade-up">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <div class="card-icon mb-3">
                        <i class="bi bi-star fs-1" style="color: #C96A2B;"></i>
                    </div>
                    <h5 class="card-title fw-bold" style="color: #7B1E1E;">Sacred Rituals</h5>
                    <p class="card-text text-muted">
                        Daily poojas, special vazhipads, and seasonal festivals are conducted with strict adherence
                        to Tantric traditions and Kerala Hindu customs.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     FEATURED POOJAS / VAZHIPADS SECTION
     ===================================================================== -->
<section class="featured-poojas-section py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-animate="fade-up">
                <span class="section-label text-warning fw-semibold text-uppercase letter-spacing-2">Sacred Offerings</span>
                <h2 class="section-title mt-2" style="font-family: 'Cinzel', serif; color: #7B1E1E;">
                    Featured Vazhipads &amp; Poojas
                </h2>
                <p class="text-muted mt-3">
                    Book a vazhipad and receive the blessings of Lord Ganapathi. Each offering is performed by
                    experienced priests following traditional Kerala rituals.
                </p>
            </div>
        </div>

        <?php if (! empty($featuredVazhipads)): ?>
        <div class="row g-4">
            <?php foreach ($featuredVazhipads as $vazhipad): ?>
            <div class="col-sm-6 col-lg-4" data-animate="fade-up">
                <div class="card vazhipad-card h-100 border-0 shadow-sm">
                    <?php if (! empty($vazhipad['image'])): ?>
                    <img src="<?= base_url('uploads/vazhipads/' . esc($vazhipad['image'])) ?>"
                         class="card-img-top"
                         alt="<?= esc($vazhipad['name']) ?>"
                         loading="lazy"
                         style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                    <div class="card-img-top d-flex align-items-center justify-content-center bg-warning bg-opacity-10"
                         style="height: 200px;">
                        <i class="bi bi-flower1 fs-1" style="color: #C96A2B;"></i>
                    </div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #7B1E1E;">
                            <?= esc($vazhipad['name']) ?>
                        </h5>
                        <?php if (! empty($vazhipad['timing'])): ?>
                        <p class="card-text text-muted small mb-2">
                            <i class="bi bi-clock me-1"></i><?= esc($vazhipad['timing']) ?>
                        </p>
                        <?php endif; ?>
                        <?php if (! empty($vazhipad['description'])): ?>
                        <p class="card-text text-muted small flex-grow-1">
                            <?= esc(mb_substr($vazhipad['description'], 0, 100)) ?><?= mb_strlen($vazhipad['description']) > 100 ? '…' : '' ?>
                        </p>
                        <?php endif; ?>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <span class="vazhipad-price fw-bold fs-5" style="color: #C96A2B;">
                                <?= format_price((float) $vazhipad['price']) ?>
                            </span>
                            <a href="<?= site_url('vazhipads/' . esc($vazhipad['slug'])) ?>"
                               class="btn btn-sm btn-danger">
                                Book Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5" data-animate="fade-up">
            <a href="<?= site_url('vazhipads') ?>" class="btn btn-outline-danger btn-lg">
                View All Vazhipads <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
        <?php else: ?>
        <div class="text-center py-5" data-animate="fade-up">
            <i class="bi bi-flower1 fs-1 text-muted"></i>
            <p class="text-muted mt-3">Vazhipads will be listed here soon. Please check back later.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- =====================================================================
     DONATION CTA SECTION
     ===================================================================== -->
<section class="donation-cta-section py-5 text-white"
         style="background: linear-gradient(135deg, #7B1E1E, #C96A2B);">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-7" data-animate="fade-up">
                <i class="bi bi-heart-fill fs-1 mb-3 d-block" style="color: rgba(255,255,255,0.8);"></i>
                <h2 class="fw-bold mb-3" style="font-family: 'Cinzel', serif;">
                    Support the Temple
                </h2>
                <p class="lead mb-4" style="color: rgba(255,255,255,0.9);">
                    Your generous donations help us maintain the temple, conduct daily poojas, and serve the
                    community. Every contribution, big or small, is a blessing.
                </p>
                <a href="<?= site_url('donate') ?>" class="btn btn-warning btn-lg fw-semibold px-5">
                    <i class="bi bi-gift me-2"></i>Make a Donation
                </a>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     GALLERY PREVIEW SECTION
     ===================================================================== -->
<section class="gallery-preview-section py-5">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-animate="fade-up">
                <span class="section-label text-warning fw-semibold text-uppercase letter-spacing-2">Gallery</span>
                <h2 class="section-title mt-2" style="font-family: 'Cinzel', serif; color: #7B1E1E;">
                    Temple Moments
                </h2>
                <p class="text-muted mt-3">
                    A glimpse into the divine atmosphere, festivals, and daily life at the temple.
                </p>
            </div>
        </div>

        <?php if (! empty($galleryPreview)): ?>
        <div class="row g-3">
            <?php foreach ($galleryPreview as $item): ?>
            <div class="col-6 col-sm-4 col-lg-3" data-animate="fade-up">
                <a href="<?= site_url('gallery') ?>" class="gallery-preview-item d-block rounded overflow-hidden shadow-sm">
                    <img src="<?= base_url('uploads/gallery/' . esc($item['file_path'])) ?>"
                         alt="<?= esc($item['caption'] ?? 'Temple gallery image') ?>"
                         class="img-fluid w-100"
                         loading="lazy"
                         style="height: 180px; object-fit: cover; transition: transform 0.3s ease;">
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5" data-animate="fade-up">
            <a href="<?= site_url('gallery') ?>" class="btn btn-outline-danger btn-lg">
                View Full Gallery <i class="bi bi-images ms-2"></i>
            </a>
        </div>
        <?php else: ?>
        <div class="text-center py-5" data-animate="fade-up">
            <i class="bi bi-images fs-1 text-muted"></i>
            <p class="text-muted mt-3">Gallery images will appear here soon.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- =====================================================================
     CONTACT INFO SECTION
     ===================================================================== -->
<section class="contact-info-section py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-animate="fade-up">
                <span class="section-label text-warning fw-semibold text-uppercase letter-spacing-2">Find Us</span>
                <h2 class="section-title mt-2" style="font-family: 'Cinzel', serif; color: #7B1E1E;">
                    Contact &amp; Location
                </h2>
            </div>
        </div>
        <div class="row g-4 align-items-start">
            <div class="col-lg-5" data-animate="fade-up">
                <div class="contact-info-card p-4 bg-white rounded-3 shadow-sm h-100">
                    <h5 class="fw-bold mb-4" style="color: #7B1E1E;">Temple Information</h5>

                    <?php $address = temple_setting('temple_address', ''); ?>
                    <?php if (! empty($address)): ?>
                    <div class="d-flex mb-3">
                        <i class="bi bi-geo-alt-fill me-3 mt-1 flex-shrink-0" style="color: #C96A2B; font-size: 1.2rem;"></i>
                        <div>
                            <strong class="d-block text-dark">Address</strong>
                            <span class="text-muted"><?= nl2br(esc($address)) ?></span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php $phone = temple_setting('temple_phone', ''); ?>
                    <?php if (! empty($phone)): ?>
                    <div class="d-flex mb-3">
                        <i class="bi bi-telephone-fill me-3 mt-1 flex-shrink-0" style="color: #C96A2B; font-size: 1.2rem;"></i>
                        <div>
                            <strong class="d-block text-dark">Phone</strong>
                            <a href="tel:<?= esc($phone) ?>" class="text-muted text-decoration-none">
                                <?= esc($phone) ?>
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php $email = temple_setting('temple_email', ''); ?>
                    <?php if (! empty($email)): ?>
                    <div class="d-flex mb-3">
                        <i class="bi bi-envelope-fill me-3 mt-1 flex-shrink-0" style="color: #C96A2B; font-size: 1.2rem;"></i>
                        <div>
                            <strong class="d-block text-dark">Email</strong>
                            <a href="mailto:<?= esc($email) ?>" class="text-muted text-decoration-none">
                                <?= esc($email) ?>
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="mt-4">
                        <a href="<?= site_url('contact') ?>" class="btn btn-danger w-100">
                            <i class="bi bi-chat-dots me-2"></i>Send Us a Message
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-animate="fade-up">
                <?php $mapsEmbed = temple_setting('google_maps_embed', ''); ?>
                <?php if (! empty($mapsEmbed)): ?>
                <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow-sm">
                    <?= $mapsEmbed ?>
                </div>
                <?php else: ?>
                <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow-sm bg-secondary d-flex align-items-center justify-content-center">
                    <div class="text-center text-white p-4">
                        <i class="bi bi-map fs-1 mb-2 d-block"></i>
                        <p class="mb-0">Map will be displayed here once configured.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Hero Swiper Init (inline — runs after Swiper JS loaded by layout) -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swiper !== 'undefined') {
        new Swiper('.hero-swiper', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            effect: 'fade',
            fadeEffect: { crossFade: true },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    }
});
</script>

<?= $this->endSection() ?>
