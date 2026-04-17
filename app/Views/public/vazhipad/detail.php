<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/alerts') ?>

<!-- =====================================================================
     PAGE HEADER
     ===================================================================== -->
<section class="page-header py-5 text-white"
         style="background: linear-gradient(135deg, #7B1E1E, #C96A2B);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="fw-bold mb-2" style="font-family: 'Cinzel', serif;">
                    <i class="bi bi-flower1 me-2"></i><?= esc($vazhipad['name']) ?>
                </h1>
                <?php if (! empty($vazhipad['timing'])): ?>
                <p class="mb-0 opacity-75">
                    <i class="bi bi-clock me-1"></i><?= esc($vazhipad['timing']) ?>
                </p>
                <?php endif; ?>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-lg-end mb-0">
                        <li class="breadcrumb-item">
                            <a href="<?= site_url('/') ?>" class="text-white text-decoration-none opacity-75">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="<?= site_url('vazhipads') ?>" class="text-white text-decoration-none opacity-75">Vazhipads</a>
                        </li>
                        <li class="breadcrumb-item active text-white" aria-current="page">
                            <?= esc($vazhipad['name']) ?>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     VAZHIPAD DETAIL — TWO-COLUMN LAYOUT
     ===================================================================== -->
<section class="vazhipad-detail-section py-5">
    <div class="container">
        <div class="row g-5">

            <!-- ============================================================
                 LEFT COLUMN — Image, Description, Timing, Devotee Info
                 ============================================================ -->
            <div class="col-lg-7">

                <!-- Image or placeholder -->
                <?php if (! empty($vazhipad['image'])): ?>
                <div class="rounded-3 overflow-hidden shadow mb-4">
                    <img src="<?= base_url('uploads/vazhipads/' . esc($vazhipad['image'])) ?>"
                         alt="<?= esc($vazhipad['name']) ?>"
                         class="img-fluid w-100"
                         loading="lazy"
                         style="max-height: 420px; object-fit: cover;">
                </div>
                <?php else: ?>
                <div class="rounded-3 overflow-hidden shadow mb-4 d-flex align-items-center justify-content-center bg-warning bg-opacity-10"
                     style="height: 300px;">
                    <i class="bi bi-flower1" style="font-size: 5rem; color: #C96A2B;"></i>
                </div>
                <?php endif; ?>

                <!-- Description -->
                <?php if (! empty($vazhipad['description'])): ?>
                <div class="vazhipad-description mb-4">
                    <h4 class="fw-bold mb-3" style="color: #7B1E1E;">About This Vazhipad</h4>
                    <div class="text-muted lh-lg">
                        <?= nl2br(esc($vazhipad['description'])) ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Timing -->
                <?php if (! empty($vazhipad['timing'])): ?>
                <div class="vazhipad-timing mb-4 p-3 bg-light rounded-3 border-start border-4 border-warning">
                    <h6 class="fw-bold mb-1" style="color: #7B1E1E;">
                        <i class="bi bi-clock me-2"></i>Timing
                    </h6>
                    <p class="mb-0 text-muted"><?= esc($vazhipad['timing']) ?></p>
                </div>
                <?php endif; ?>

                <!-- Assigned Devotee Info -->
                <?php if (! empty($vazhipad['devotee_name'])): ?>
                <div class="devotee-info-card p-4 bg-white rounded-3 shadow-sm border">
                    <h5 class="fw-bold mb-3" style="color: #7B1E1E;">
                        <i class="bi bi-person-circle me-2"></i>Assigned Devotee
                    </h5>
                    <div class="d-flex align-items-center gap-3">
                        <?php if (! empty($vazhipad['devotee_image'])): ?>
                        <img src="<?= base_url('uploads/devotees/' . esc($vazhipad['devotee_image'])) ?>"
                             alt="<?= esc($vazhipad['devotee_name']) ?>"
                             class="rounded-circle shadow-sm"
                             width="64" height="64"
                             style="object-fit: cover;"
                             loading="lazy">
                        <?php else: ?>
                        <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:64px;height:64px;">
                            <i class="bi bi-person-fill fs-3" style="color: #C96A2B;"></i>
                        </div>
                        <?php endif; ?>
                        <div>
                            <p class="fw-semibold mb-0" style="color: #7B1E1E;">
                                <?= esc($vazhipad['devotee_name']) ?>
                            </p>
                            <?php if (! empty($vazhipad['devotee_slug'])): ?>
                            <a href="<?= site_url('devotees/' . esc($vazhipad['devotee_slug'])) ?>"
                               class="small text-decoration-none" style="color: #C96A2B;">
                                View Profile <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            </div><!-- /.col-lg-7 -->

            <!-- ============================================================
                 RIGHT COLUMN — Price Card, Add to Cart, Date Picker, Qty
                 ============================================================ -->
            <div class="col-lg-5">
                <div class="sticky-top" style="top: 90px;">
                    <div class="card border-0 shadow-lg rounded-3 overflow-hidden">

                        <!-- Card header -->
                        <div class="card-header text-white py-3"
                             style="background: linear-gradient(135deg, #7B1E1E, #C96A2B);">
                            <h5 class="mb-0 fw-bold" style="font-family: 'Cinzel', serif;">
                                <i class="bi bi-flower1 me-2"></i>Book This Vazhipad
                            </h5>
                        </div>

                        <div class="card-body p-4">

                            <!-- Price display -->
                            <div class="text-center mb-4">
                                <span class="display-6 fw-bold" style="color: #C96A2B;">
                                    <?= format_price((float) $vazhipad['price']) ?>
                                </span>
                                <p class="text-muted small mb-0">per booking</p>
                            </div>

                            <!-- Add to Cart form -->
                            <form action="<?= site_url('booking/cart/add') ?>" method="post" id="add-to-cart-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="vazhipad_id" value="<?= esc($vazhipad['id']) ?>">

                                <!-- Booking date picker -->
                                <div class="mb-3">
                                    <label for="booking_date" class="form-label fw-semibold text-dark">
                                        <i class="bi bi-calendar3 me-1"></i>Booking Date
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="date"
                                           id="booking_date"
                                           name="booking_date"
                                           class="form-control"
                                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                                           required
                                           aria-required="true">
                                </div>

                                <!-- Quantity selector -->
                                <div class="mb-4">
                                    <label for="quantity" class="form-label fw-semibold text-dark">
                                        <i class="bi bi-hash me-1"></i>Quantity
                                    </label>
                                    <div class="input-group">
                                        <button type="button"
                                                class="btn btn-outline-secondary"
                                                id="qty-minus"
                                                aria-label="Decrease quantity">
                                            <i class="bi bi-dash"></i>
                                        </button>
                                        <input type="number"
                                               id="quantity"
                                               name="quantity"
                                               class="form-control text-center"
                                               value="1"
                                               min="1"
                                               max="<?= esc($vazhipad['max_slots_per_day'] ?? 10) ?>"
                                               aria-label="Quantity">
                                        <button type="button"
                                                class="btn btn-outline-secondary"
                                                id="qty-plus"
                                                aria-label="Increase quantity">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Add to Cart CTA -->
                                <button type="submit" class="btn btn-danger w-100 btn-lg fw-semibold">
                                    <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                </button>

                                <!-- View Cart link -->
                                <a href="<?= site_url('booking/cart') ?>"
                                   class="btn btn-outline-secondary w-100 mt-2">
                                    <i class="bi bi-cart3 me-2"></i>View Cart
                                </a>
                            </form>

                        </div><!-- /.card-body -->

                        <!-- Availability badge -->
                        <div class="card-footer bg-light text-center py-2">
                            <?php if ($vazhipad['is_available']): ?>
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i>Available for Booking
                            </span>
                            <?php else: ?>
                            <span class="badge bg-secondary">
                                <i class="bi bi-x-circle me-1"></i>Currently Unavailable
                            </span>
                            <?php endif; ?>
                        </div>

                    </div><!-- /.card -->

                    <!-- Back to list link -->
                    <div class="text-center mt-3">
                        <a href="<?= site_url('vazhipads') ?>" class="text-muted text-decoration-none small">
                            <i class="bi bi-arrow-left me-1"></i>Back to All Vazhipads
                        </a>
                    </div>

                </div><!-- /.sticky-top -->
            </div><!-- /.col-lg-5 -->

        </div><!-- /.row -->
    </div><!-- /.container -->
</section>

<!-- =====================================================================
     INLINE JS — Quantity +/- buttons
     ===================================================================== -->
<script>
(function () {
    'use strict';

    var qtyInput = document.getElementById('quantity');
    var maxQty   = parseInt(qtyInput.getAttribute('max'), 10) || 10;

    document.getElementById('qty-minus').addEventListener('click', function () {
        var val = parseInt(qtyInput.value, 10);
        if (val > 1) {
            qtyInput.value = val - 1;
        }
    });

    document.getElementById('qty-plus').addEventListener('click', function () {
        var val = parseInt(qtyInput.value, 10);
        if (val < maxQty) {
            qtyInput.value = val + 1;
        }
    });
}());
</script>

<?= $this->endSection() ?>
