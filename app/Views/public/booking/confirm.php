<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header py-4 bg-light border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="h3 mb-1 fw-bold text-temple">Confirm Your Booking</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('booking/cart') ?>">Cart</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Confirm</li>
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
        <div class="row g-4 justify-content-center">
            <div class="col-lg-8">

                <!-- Order Summary Card -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-temple text-white">
                        <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Order Summary</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php foreach ($cart as $cartKey => $item): ?>
                        <div class="p-4 border-bottom">
                            <!-- Vazhipad row -->
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-bold mb-1"><?= esc($item['vazhipad_name']) ?></h6>
                                    <div class="small text-muted">
                                        <?php if (! empty($item['timing'])): ?>
                                        <span class="me-3"><i class="bi bi-clock me-1"></i><?= esc($item['timing']) ?></span>
                                        <?php endif; ?>
                                        <span class="me-3"><i class="bi bi-calendar me-1"></i><?= esc($item['booking_date']) ?></span>
                                        <span><i class="bi bi-hash me-1"></i>Qty: <?= (int) $item['quantity'] ?></span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="fw-semibold text-temple">
                                        <?= format_price($item['price'] * $item['quantity']) ?>
                                    </span>
                                    <div class="small text-muted"><?= format_price($item['price']) ?> × <?= (int) $item['quantity'] ?></div>
                                </div>
                            </div>

                            <!-- Offerings / Beneficiaries -->
                            <?php if (! empty($item['offerings'])): ?>
                            <div class="ms-3 mt-2">
                                <p class="small fw-semibold text-muted mb-1">
                                    <i class="bi bi-people me-1"></i>Pooja Offerings (<?= count($item['offerings']) ?>):
                                </p>
                                <ul class="list-unstyled mb-0">
                                    <?php foreach ($item['offerings'] as $offering): ?>
                                    <li class="small text-muted mb-1">
                                        <i class="bi bi-person me-1"></i>
                                        <strong><?= esc($offering['beneficiary_name']) ?></strong>
                                        &mdash;
                                        <span style="font-family: 'Noto Sans Malayalam', sans-serif;"><?= esc($offering['janma_nakshatra']) ?></span>
                                        (<?= esc($offering['nakshatra_en']) ?>)
                                        &mdash; <?= esc($offering['offering_date']) ?>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>

                        <!-- Grand Total -->
                        <div class="p-4 bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold fs-5">Grand Total</span>
                                <span class="fw-bold fs-4 text-temple"><?= format_price($total) ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Confirmation Notice -->
                <div class="alert alert-info d-flex align-items-start" role="alert">
                    <i class="bi bi-info-circle-fill me-3 mt-1 flex-shrink-0"></i>
                    <div>
                        <strong>Please review your booking carefully.</strong>
                        Once confirmed, your booking will be submitted for approval.
                        You will receive a notification once it is approved.
                    </div>
                </div>

                <!-- Confirm Form -->
                <form action="<?= site_url('booking/confirm') ?>" method="post" id="confirm-booking-form">
                    <?= csrf_field() ?>

                    <div class="d-flex gap-3 justify-content-between">
                        <a href="<?= site_url('booking/cart') ?>" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>Back to Cart
                        </a>
                        <button type="button" class="btn btn-temple btn-lg" id="btn-confirm-booking">
                            <i class="bi bi-check2-circle me-2"></i>Confirm Booking
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</section>

<!-- Confirm booking SweetAlert2 (inline — jQuery and SweetAlert2 loaded by layout) -->
<script>
(function ($) {
    'use strict';

    $('#btn-confirm-booking').on('click', function () {
        Swal.fire({
            title: 'Confirm Booking?',
            html: 'You are about to submit your booking for <strong><?= format_price($total) ?></strong>.<br>This action cannot be undone.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-check2-circle me-1"></i> Yes, Confirm',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#8B4513',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
        }).then(function (result) {
            if (result.isConfirmed) {
                $('#confirm-booking-form').submit();
            }
        });
    });

}(jQuery));
</script>

<?= $this->endSection() ?>
