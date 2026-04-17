<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header py-4 bg-light border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="h3 mb-1 fw-bold text-temple">Donation Confirmation</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('donate') ?>">Donate</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Thank You</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 text-center">

                <!-- Success Icon -->
                <div class="mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 p-4 mb-3">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 3.5rem;"></i>
                    </div>
                    <h2 class="fw-bold text-temple mb-2">Thank You for Your Donation!</h2>
                    <p class="text-muted lead">
                        Your generous contribution has been received. May Lord Ganapathi bless you abundantly.
                    </p>
                </div>

                <!-- Donation Details Card -->
                <?php if ($donation): ?>
                <div class="card shadow-sm border-0 mb-4 text-start">
                    <div class="card-header bg-temple text-white">
                        <h6 class="mb-0"><i class="bi bi-receipt me-2"></i>Donation Summary</h6>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-5 text-muted">Reference</dt>
                            <dd class="col-sm-7 fw-semibold text-temple"><?= esc($donation['reference']) ?></dd>

                            <dt class="col-sm-5 text-muted">Donor Name</dt>
                            <dd class="col-sm-7"><?= esc($donation['donor_name']) ?></dd>

                            <?php if (! empty($donation['amount'])): ?>
                            <dt class="col-sm-5 text-muted">Amount</dt>
                            <dd class="col-sm-7 fw-bold"><?= format_price((float) $donation['amount']) ?></dd>
                            <?php endif; ?>

                            <?php if (! empty($donation['purpose'])): ?>
                            <dt class="col-sm-5 text-muted">Purpose</dt>
                            <dd class="col-sm-7"><?= esc($donation['purpose']) ?></dd>
                            <?php endif; ?>

                            <dt class="col-sm-5 text-muted">Status</dt>
                            <dd class="col-sm-7">
                                <?php
                                $statusClass = match($donation['status'] ?? 'pending') {
                                    'completed' => 'success',
                                    'failed'    => 'danger',
                                    'refunded'  => 'warning',
                                    default     => 'secondary',
                                };
                                ?>
                                <span class="badge bg-<?= $statusClass ?>">
                                    <?= ucfirst(esc($donation['status'] ?? 'pending')) ?>
                                </span>
                            </dd>

                            <dt class="col-sm-5 text-muted">Date</dt>
                            <dd class="col-sm-7">
                                <?= ! empty($donation['created_at'])
                                    ? esc(date('d M Y, h:i A', strtotime($donation['created_at'])))
                                    : '—' ?>
                            </dd>
                        </dl>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-info mb-4">
                    <i class="bi bi-info-circle me-2"></i>
                    Donation reference: <strong><?= esc($ref) ?></strong>
                </div>
                <?php endif; ?>

                <!-- Action Buttons -->
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <a href="<?= site_url('donate') ?>" class="btn btn-temple btn-lg">
                        <i class="bi bi-heart-fill me-2"></i>Make Another Donation
                    </a>
                    <a href="<?= site_url('/') ?>" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-house me-2"></i>Back to Home
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
