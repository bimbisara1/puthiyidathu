<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/alerts') ?>

<!-- Page Header -->
<section class="page-header py-5 text-white"
         style="background: linear-gradient(135deg, #7B1E1E, #C96A2B);">
    <div class="container text-center">
        <h1 class="fw-bold mb-2" style="font-family: 'Cinzel', serif;" data-animate="fade-up">
            Temple Events
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item">
                    <a href="<?= site_url('/') ?>" class="text-warning text-decoration-none">Home</a>
                </li>
                <li class="breadcrumb-item active text-white" aria-current="page">Events</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Events Listing -->
<section class="events-section py-5">
    <div class="container">

        <?php if (! empty($events)): ?>

        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center" data-animate="fade-up">
                <span class="section-label text-warning fw-semibold text-uppercase letter-spacing-2">Upcoming</span>
                <h2 class="mt-2" style="font-family: 'Cinzel', serif; color: #7B1E1E;">
                    Upcoming Events &amp; Festivals
                </h2>
                <p class="text-muted mt-3">
                    Join us for these special occasions and experience the divine atmosphere of the temple.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($events as $event): ?>
            <div class="col-md-6 col-lg-4" data-animate="fade-up">
                <div class="card event-card h-100 border-0 shadow-sm">
                    <?php if (! empty($event['image'])): ?>
                    <img src="<?= base_url('uploads/events/' . esc($event['image'])) ?>"
                         class="card-img-top"
                         alt="<?= esc($event['title'] ?? 'Event') ?>"
                         loading="lazy"
                         style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                    <div class="card-img-top d-flex align-items-center justify-content-center"
                         style="height: 200px; background: linear-gradient(135deg, #7B1E1E20, #C96A2B20);">
                        <i class="bi bi-calendar-event fs-1" style="color: #C96A2B;"></i>
                    </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <?php if (! empty($event['event_date'])): ?>
                        <div class="event-date-badge mb-2">
                            <span class="badge" style="background-color: #C96A2B;">
                                <i class="bi bi-calendar3 me-1"></i>
                                <?= esc(date('d M Y', strtotime($event['event_date']))) ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        <h5 class="card-title fw-bold" style="color: #7B1E1E;">
                            <?= esc($event['title'] ?? '') ?>
                        </h5>
                        <?php if (! empty($event['description'])): ?>
                        <p class="card-text text-muted small">
                            <?= esc(mb_substr($event['description'], 0, 120)) ?><?= mb_strlen($event['description'] ?? '') > 120 ? '…' : '' ?>
                        </p>
                        <?php endif; ?>
                    </div>
                    <?php if (! empty($event['location'])): ?>
                    <div class="card-footer bg-transparent border-top-0 pb-3">
                        <small class="text-muted">
                            <i class="bi bi-geo-alt me-1"></i><?= esc($event['location']) ?>
                        </small>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php else: ?>

        <!-- No Events State -->
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center py-5" data-animate="fade-up">
                <div class="no-events-icon mb-4">
                    <i class="bi bi-calendar-x" style="font-size: 4rem; color: #C96A2B; opacity: 0.5;"></i>
                </div>
                <h3 class="fw-bold mb-3" style="color: #7B1E1E;">No Upcoming Events</h3>
                <p class="text-muted mb-4">
                    There are no upcoming events scheduled at this time. Please check back soon or
                    contact us for information about future festivals and special poojas.
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="<?= site_url('vazhipads') ?>" class="btn btn-danger">
                        <i class="bi bi-flower1 me-2"></i>Book a Vazhipad
                    </a>
                    <a href="<?= site_url('contact') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-envelope me-2"></i>Contact Us
                    </a>
                </div>
            </div>
        </div>

        <?php endif; ?>

    </div>
</section>

<!-- Festival Calendar Info -->
<section class="festival-info-section py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-7 text-center" data-animate="fade-up">
                <span class="section-label text-warning fw-semibold text-uppercase letter-spacing-2">Annual Celebrations</span>
                <h2 class="mt-2" style="font-family: 'Cinzel', serif; color: #7B1E1E;">
                    Major Festivals
                </h2>
                <p class="text-muted mt-3">
                    The temple celebrates several major festivals throughout the year with great devotion and grandeur.
                </p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-sm-6 col-lg-3" data-animate="fade-up">
                <div class="card border-0 shadow-sm text-center p-4 h-100">
                    <i class="bi bi-stars fs-2 mb-3" style="color: #C96A2B;"></i>
                    <h6 class="fw-bold" style="color: #7B1E1E;">Vinayaka Chaturthi</h6>
                    <p class="text-muted small mb-0">The grand birthday celebration of Lord Ganapathi</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3" data-animate="fade-up">
                <div class="card border-0 shadow-sm text-center p-4 h-100">
                    <i class="bi bi-lamp fs-2 mb-3" style="color: #C96A2B;"></i>
                    <h6 class="fw-bold" style="color: #7B1E1E;">Thiruvonam</h6>
                    <p class="text-muted small mb-0">Onam festival celebrations with special poojas</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3" data-animate="fade-up">
                <div class="card border-0 shadow-sm text-center p-4 h-100">
                    <i class="bi bi-fire fs-2 mb-3" style="color: #C96A2B;"></i>
                    <h6 class="fw-bold" style="color: #7B1E1E;">Karthika Deepam</h6>
                    <p class="text-muted small mb-0">Festival of lights with thousands of oil lamps</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3" data-animate="fade-up">
                <div class="card border-0 shadow-sm text-center p-4 h-100">
                    <i class="bi bi-calendar-heart fs-2 mb-3" style="color: #C96A2B;"></i>
                    <h6 class="fw-bold" style="color: #7B1E1E;">Annual Utsavam</h6>
                    <p class="text-muted small mb-0">The grand annual festival with processions and rituals</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
