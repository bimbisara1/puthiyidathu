<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header py-4" style="background: linear-gradient(135deg, #7B1E1E 0%, #C96A2B 100%);">
    <div class="container">
        <h1 class="text-white mb-1" style="font-family: 'Cinzel', serif;">My Donations</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-warning">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>" class="text-warning">Dashboard</a></li>
                <li class="breadcrumb-item active text-white-50">My Donations</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <?= $this->include('partials/alerts') ?>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-semibold">Donation History</h5>
                <a href="<?= site_url('donate') ?>" class="btn btn-sm text-white"
                   style="background:linear-gradient(135deg,#7B1E1E,#C96A2B);">
                    <i class="bi bi-heart me-1"></i> Make a Donation
                </a>
            </div>
            <div class="card-body p-0">

                <?php if (empty($donations)): ?>
                    <!-- Empty State -->
                    <div class="text-center py-5">
                        <i class="bi bi-heart fs-1 d-block mb-3 opacity-50" style="color:#D4AF37;"></i>
                        <h5 class="text-muted">No donations yet</h5>
                        <p class="text-muted mb-4">
                            Your generosity helps the temple continue its sacred services.
                            Make your first donation today.
                        </p>
                        <a href="<?= site_url('donate') ?>" class="btn text-white px-4"
                           style="background:linear-gradient(135deg,#7B1E1E,#C96A2B);">
                            <i class="bi bi-heart me-2"></i> Donate Now
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Reference</th>
                                    <th>Date</th>
                                    <th class="text-end">Amount</th>
                                    <th>Purpose</th>
                                    <th class="pe-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($donations as $donation): ?>
                                    <?php
                                    $statusMap = [
                                        'pending'   => ['badge' => 'warning',   'icon' => 'hourglass-split'],
                                        'completed' => ['badge' => 'success',   'icon' => 'check-circle'],
                                        'failed'    => ['badge' => 'danger',    'icon' => 'x-circle'],
                                        'refunded'  => ['badge' => 'secondary', 'icon' => 'arrow-counterclockwise'],
                                    ];
                                    $s = $statusMap[$donation['status']] ?? ['badge' => 'secondary', 'icon' => 'circle'];
                                    ?>
                                    <tr>
                                        <td class="ps-3">
                                            <span class="fw-medium"><?= esc($donation['reference']) ?></span>
                                        </td>
                                        <td class="text-muted small">
                                            <?= esc(date('d M Y', strtotime($donation['created_at']))) ?>
                                        </td>
                                        <td class="text-end fw-medium" style="color:#7B1E1E;">
                                            <?= format_price((float) $donation['amount']) ?>
                                        </td>
                                        <td class="text-muted">
                                            <?= esc($donation['purpose'] ?: '—') ?>
                                        </td>
                                        <td class="pe-3">
                                            <span class="badge bg-<?= $s['badge'] ?>">
                                                <i class="bi bi-<?= $s['icon'] ?> me-1"></i>
                                                <?= esc(ucfirst($donation['status'])) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination placeholder -->
                    <?php if (! empty($pager)): ?>
                        <div class="d-flex justify-content-center py-3">
                            <?= $pager->links() ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

            </div>
        </div>

    </div>
</section>

<?= $this->endSection() ?>
