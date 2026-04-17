<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">

                <!-- Success Card -->
                <div class="card shadow border-0 text-center">
                    <div class="card-body py-5 px-4">

                        <!-- Success Icon -->
                        <div class="mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10"
                                 style="width:90px;height:90px;">
                                <i class="bi bi-check-circle-fill text-success" style="font-size:3rem;"></i>
                            </div>
                        </div>

                        <h1 class="h3 fw-bold text-temple mb-2">Booking Confirmed!</h1>
                        <p class="text-muted mb-4">
                            Thank you for your booking. Your request has been received and is pending approval.
                            You will be notified once it is approved.
                        </p>

                        <!-- Booking Reference -->
                        <?php if (! empty($booking)): ?>
                        <div class="alert alert-light border mb-4 d-inline-block px-5">
                            <div class="small text-muted mb-1">Booking Reference</div>
                            <div class="fw-bold fs-4 text-temple font-monospace"><?= esc($booking['reference']) ?></div>
                            <div class="small text-muted mt-1">
                                Status:
                                <span class="badge bg-warning text-dark"><?= ucfirst(esc($booking['status'])) ?></span>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-light border mb-4 d-inline-block px-5">
                            <div class="small text-muted mb-1">Booking Reference</div>
                            <div class="fw-bold fs-4 text-temple font-monospace"><?= esc($ref) ?></div>
                        </div>
                        <?php endif; ?>

                        <!-- Action Links -->
                        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mt-2">

                            <?php if (! empty($booking)): ?>
                            <!-- Download Receipt -->
                            <a href="<?= site_url('my-bookings/' . (int) $booking['id'] . '/receipt') ?>"
                               class="btn btn-outline-temple">
                                <i class="bi bi-file-earmark-pdf me-2"></i>Download Receipt
                            </a>

                            <!-- View Booking Details -->
                            <a href="<?= site_url('my-bookings/' . (int) $booking['id']) ?>"
                               class="btn btn-temple">
                                <i class="bi bi-eye me-2"></i>View Booking Details
                            </a>
                            <?php endif; ?>

                        </div>

                        <hr class="my-4">

                        <!-- Continue Browsing -->
                        <div>
                            <a href="<?= site_url('vazhipads') ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-grid me-2"></i>Continue Browsing Vazhipads
                            </a>
                        </div>

                    </div>
                </div>

                <!-- My Bookings Link -->
                <div class="text-center mt-4">
                    <a href="<?= site_url('my-bookings') ?>" class="text-muted small">
                        <i class="bi bi-clock-history me-1"></i>View all my bookings
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
