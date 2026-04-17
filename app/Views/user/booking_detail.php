<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header py-4" style="background: linear-gradient(135deg, #7B1E1E 0%, #C96A2B 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="text-white mb-1" style="font-family: 'Cinzel', serif;">Booking Details</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-warning">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('my-bookings') ?>" class="text-warning">My Bookings</a></li>
                        <li class="breadcrumb-item active text-white-50"><?= esc($booking['reference']) ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <?= $this->include('partials/alerts') ?>

        <?php
        $statusMap = [
            'pending'   => ['badge' => 'warning',   'icon' => 'hourglass-split'],
            'approved'  => ['badge' => 'success',   'icon' => 'check-circle'],
            'rejected'  => ['badge' => 'danger',    'icon' => 'x-circle'],
            'completed' => ['badge' => 'primary',   'icon' => 'check-circle-fill'],
            'cancelled' => ['badge' => 'secondary', 'icon' => 'slash-circle'],
        ];
        $s = $statusMap[$booking['status']] ?? ['badge' => 'secondary', 'icon' => 'circle'];
        ?>

        <!-- Booking Header Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row align-items-center g-3">
                    <div class="col-sm-6 col-md-3">
                        <div class="text-muted small mb-1">Reference</div>
                        <div class="fw-bold fs-5"><?= esc($booking['reference']) ?></div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="text-muted small mb-1">Booking Date</div>
                        <div class="fw-medium">
                            <?= esc(date('d M Y', strtotime($booking['booking_date']))) ?>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="text-muted small mb-1">Status</div>
                        <span class="badge bg-<?= $s['badge'] ?> fs-6">
                            <i class="bi bi-<?= $s['icon'] ?> me-1"></i>
                            <?= esc(ucfirst($booking['status'])) ?>
                        </span>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="text-muted small mb-1">Total Amount</div>
                        <div class="fw-bold fs-5" style="color:#7B1E1E;">
                            <?= format_price((float) $booking['total_amount']) ?>
                        </div>
                    </div>
                </div>

                <?php if (in_array($booking['status'], ['approved', 'completed'])): ?>
                    <div class="mt-3 pt-3 border-top">
                        <a href="<?= site_url('my-bookings/' . (int) $booking['id'] . '/receipt') ?>"
                           class="btn text-white"
                           style="background:linear-gradient(135deg,#7B1E1E,#C96A2B);">
                            <i class="bi bi-download me-2"></i> Download Receipt
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Booking Items -->
        <?php if (! empty($items)): ?>
            <?php foreach ($items as $item): ?>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h6 class="mb-0 fw-semibold">
                                <i class="bi bi-flower1 me-2" style="color:#7B1E1E;"></i>
                                <?= esc($item['vazhipad_name'] ?? 'Vazhipad') ?>
                            </h6>
                            <div class="d-flex gap-3 text-muted small">
                                <span>
                                    <i class="bi bi-calendar3 me-1"></i>
                                    <?= esc(date('d M Y', strtotime($item['item_date']))) ?>
                                </span>
                                <span>
                                    <i class="bi bi-hash me-1"></i>
                                    Qty: <?= (int) $item['quantity'] ?>
                                </span>
                                <span class="fw-medium" style="color:#7B1E1E;">
                                    <?= format_price((float) $item['unit_price']) ?> each
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Offerings for this item -->
                    <?php if (! empty($item['offerings'])): ?>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">Beneficiary Name</th>
                                            <th>
                                                Nakshatra
                                                <span class="text-muted small fw-normal">(Malayalam)</span>
                                            </th>
                                            <th>
                                                Nakshatra
                                                <span class="text-muted small fw-normal">(English)</span>
                                            </th>
                                            <th class="pe-3">Offering Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($item['offerings'] as $offering): ?>
                                            <tr>
                                                <td class="ps-3 fw-medium">
                                                    <?= esc($offering['beneficiary_name']) ?>
                                                </td>
                                                <td style="font-family: 'Noto Sans Malayalam', sans-serif; font-size: 1rem;">
                                                    <?= esc($offering['janma_nakshatra']) ?>
                                                </td>
                                                <td class="text-muted">
                                                    <?= esc($offering['nakshatra_en']) ?>
                                                </td>
                                                <td class="pe-3 text-muted small">
                                                    <?= esc(date('d M Y', strtotime($offering['offering_date']))) ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="card-body text-muted small">
                            No individual offerings recorded for this item.
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info">No booking items found.</div>
        <?php endif; ?>

        <div class="mt-2">
            <a href="<?= site_url('my-bookings') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to My Bookings
            </a>
        </div>

    </div>
</section>

<?= $this->endSection() ?>
