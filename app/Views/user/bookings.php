<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header py-4" style="background: linear-gradient(135deg, #7B1E1E 0%, #C96A2B 100%);">
    <div class="container">
        <h1 class="text-white mb-1" style="font-family: 'Cinzel', serif;">My Bookings</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-warning">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>" class="text-warning">Dashboard</a></li>
                <li class="breadcrumb-item active text-white-50">My Bookings</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <?= $this->include('partials/alerts') ?>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-semibold">Booking History</h5>
                <a href="<?= site_url('vazhipads') ?>" class="btn btn-sm text-white"
                   style="background:linear-gradient(135deg,#7B1E1E,#C96A2B);">
                    <i class="bi bi-plus-lg me-1"></i> New Booking
                </a>
            </div>
            <div class="card-body p-0">

                <?php if (empty($bookings)): ?>
                    <!-- Empty State -->
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x fs-1 d-block mb-3 opacity-50" style="color:#7B1E1E;"></i>
                        <h5 class="text-muted">No bookings yet</h5>
                        <p class="text-muted mb-4">You haven't made any vazhipad bookings. Start by browsing available vazhipads.</p>
                        <a href="<?= site_url('vazhipads') ?>" class="btn text-white px-4"
                           style="background:linear-gradient(135deg,#7B1E1E,#C96A2B);">
                            <i class="bi bi-flower1 me-2"></i> Browse Vazhipads
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Reference</th>
                                    <th>Booking Date</th>
                                    <th>Status</th>
                                    <th class="text-end">Total Amount</th>
                                    <th class="text-center pe-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $booking): ?>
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
                                    <tr>
                                        <td class="ps-3">
                                            <span class="fw-medium"><?= esc($booking['reference']) ?></span>
                                        </td>
                                        <td class="text-muted small">
                                            <?= esc(date('d M Y', strtotime($booking['booking_date']))) ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $s['badge'] ?>">
                                                <i class="bi bi-<?= $s['icon'] ?> me-1"></i>
                                                <?= esc(ucfirst($booking['status'])) ?>
                                            </span>
                                        </td>
                                        <td class="text-end fw-medium">
                                            <?= format_price((float) $booking['total_amount']) ?>
                                        </td>
                                        <td class="text-center pe-3">
                                            <div class="d-flex gap-1 justify-content-center">
                                                <a href="<?= site_url('my-bookings/' . (int) $booking['id']) ?>"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="View Details">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <?php if (in_array($booking['status'], ['approved', 'completed'])): ?>
                                                    <a href="<?= site_url('my-bookings/' . (int) $booking['id'] . '/receipt') ?>"
                                                       class="btn btn-sm btn-outline-success"
                                                       title="Download Receipt">
                                                        <i class="bi bi-download"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination placeholder — wire up CI4 pager when paginate() is used -->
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
