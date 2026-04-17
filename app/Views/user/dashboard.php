<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header py-4" style="background: linear-gradient(135deg, #7B1E1E 0%, #C96A2B 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="text-white mb-1" style="font-family: 'Cinzel', serif;">My Dashboard</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-warning">Home</a></li>
                        <li class="breadcrumb-item active text-white-50">Dashboard</li>
                    </ol>
                </nav>
            </div>
            <div class="col-auto">
                <span class="text-white-50 small">
                    Welcome, <?= esc(session()->get('user_name') ?? 'Devotee') ?>
                </span>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <?= $this->include('partials/alerts') ?>

        <!-- Summary Cards -->
        <div class="row g-4 mb-5">
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:56px;height:56px;background:rgba(123,30,30,0.1);">
                            <i class="bi bi-calendar-check fs-4" style="color:#7B1E1E;"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold" style="color:#7B1E1E;"><?= (int) $totalBookings ?></div>
                            <div class="text-muted small">Total Bookings</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:56px;height:56px;background:rgba(255,193,7,0.15);">
                            <i class="bi bi-hourglass-split fs-4 text-warning"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold text-warning"><?= (int) $pendingBookings ?></div>
                            <div class="text-muted small">Pending Bookings</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:56px;height:56px;background:rgba(25,135,84,0.1);">
                            <i class="bi bi-check-circle fs-4 text-success"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold text-success"><?= (int) $approvedBookings ?></div>
                            <div class="text-muted small">Approved Bookings</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:56px;height:56px;background:rgba(212,175,55,0.15);">
                            <i class="bi bi-heart fs-4" style="color:#D4AF37;"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold" style="color:#D4AF37;"><?= (int) $donationCount ?></div>
                            <div class="text-muted small">Total Donations</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Recent Bookings -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                        <h5 class="mb-0 fw-semibold">Recent Bookings</h5>
                        <a href="<?= site_url('my-bookings') ?>" class="btn btn-sm btn-outline-secondary">
                            View All <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($recentBookings)): ?>
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x fs-1 d-block mb-2 opacity-50"></i>
                                <p class="mb-0">No bookings yet.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">Reference</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th class="text-end">Amount</th>
                                            <th class="text-center pe-3">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentBookings as $booking): ?>
                                            <tr>
                                                <td class="ps-3">
                                                    <span class="fw-medium"><?= esc($booking['reference']) ?></span>
                                                </td>
                                                <td class="text-muted small">
                                                    <?= esc(date('d M Y', strtotime($booking['booking_date']))) ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $statusMap = [
                                                        'pending'   => 'warning',
                                                        'approved'  => 'success',
                                                        'rejected'  => 'danger',
                                                        'completed' => 'primary',
                                                        'cancelled' => 'secondary',
                                                    ];
                                                    $badge = $statusMap[$booking['status']] ?? 'secondary';
                                                    ?>
                                                    <span class="badge bg-<?= $badge ?>">
                                                        <?= esc(ucfirst($booking['status'])) ?>
                                                    </span>
                                                </td>
                                                <td class="text-end fw-medium">
                                                    <?= format_price((float) $booking['total_amount']) ?>
                                                </td>
                                                <td class="text-center pe-3">
                                                    <a href="<?= site_url('my-bookings/' . (int) $booking['id']) ?>"
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-semibold">Quick Links</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="<?= site_url('vazhipads') ?>"
                               class="btn btn-outline-secondary text-start d-flex align-items-center gap-2">
                                <i class="bi bi-flower1" style="color:#7B1E1E;"></i>
                                Browse Vazhipads
                            </a>
                            <a href="<?= site_url('donate') ?>"
                               class="btn btn-outline-secondary text-start d-flex align-items-center gap-2">
                                <i class="bi bi-heart" style="color:#D4AF37;"></i>
                                Make a Donation
                            </a>
                            <a href="<?= site_url('my-bookings') ?>"
                               class="btn btn-outline-secondary text-start d-flex align-items-center gap-2">
                                <i class="bi bi-calendar-check" style="color:#7B1E1E;"></i>
                                View All Bookings
                            </a>
                            <a href="<?= site_url('profile') ?>"
                               class="btn btn-outline-secondary text-start d-flex align-items-center gap-2">
                                <i class="bi bi-person-circle" style="color:#7B1E1E;"></i>
                                My Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?= $this->endSection() ?>
