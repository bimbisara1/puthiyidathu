<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-speedometer2 me-2"></i>Temple Admin Dashboard</h4>
    <div class="d-flex gap-2">
        <a href="<?= site_url('temple-admin/bookings/create') ?>" class="btn btn-sm btn-success">
            <i class="bi bi-calendar-plus me-1"></i>New Walk-in Booking
        </a>
        <a href="<?= site_url('temple-admin/donations/create') ?>" class="btn btn-sm btn-warning">
            <i class="bi bi-heart me-1"></i>Record Donation
        </a>
    </div>
</div>

<?= $this->include('partials/alerts') ?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-calendar-check fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Bookings</div>
                    <div class="fw-bold fs-5"><?= number_format((int) $totalBookings) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                    <i class="bi bi-hourglass-split fs-4 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Pending Approvals</div>
                    <div class="fw-bold fs-5"><?= number_format((int) $pendingBookings) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 p-3">
                    <i class="bi bi-heart fs-4 text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Donations</div>
                    <div class="fw-bold fs-5"><?= number_format((int) $totalDonations) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 p-3">
                    <i class="bi bi-people fs-4 text-info"></i>
                </div>
                <div>
                    <div class="text-muted small">Registered Devotees</div>
                    <div class="fw-bold fs-5"><?= number_format((int) $totalDevotees) ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0"><i class="bi bi-lightning me-2 text-warning"></i>Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= site_url('temple-admin/bookings/create') ?>" class="btn btn-outline-success">
                        <i class="bi bi-calendar-plus me-2"></i>Create Walk-in Booking
                    </a>
                    <a href="<?= site_url('temple-admin/donations/create') ?>" class="btn btn-outline-warning">
                        <i class="bi bi-heart me-2"></i>Record Cash Donation
                    </a>
                    <a href="<?= site_url('temple-admin/bookings?status=pending') ?>" class="btn btn-outline-primary">
                        <i class="bi bi-hourglass-split me-2"></i>View Pending Bookings
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Recent Bookings</h6>
                <a href="<?= site_url('temple-admin/bookings') ?>" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentBookings)): ?>
                    <div class="p-4 text-center text-muted">No bookings yet.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Reference</th>
                                <th>Devotee</th>
                                <th>Status</th>
                                <th class="pe-3">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentBookings as $booking): ?>
                            <tr>
                                <td class="ps-3">
                                    <a href="<?= site_url('temple-admin/bookings/' . $booking['id']) ?>" class="text-decoration-none">
                                        <code><?= esc($booking['reference']) ?></code>
                                    </a>
                                </td>
                                <td><?= esc($booking['user_name'] ?? 'N/A') ?></td>
                                <td>
                                    <?php
                                    $sc = match($booking['status']) {
                                        'approved'  => 'success',
                                        'pending'   => 'warning',
                                        'rejected'  => 'danger',
                                        'completed' => 'info',
                                        default     => 'secondary',
                                    };
                                    ?>
                                    <span class="badge bg-<?= $sc ?>"><?= ucfirst(esc($booking['status'])) ?></span>
                                </td>
                                <td class="pe-3">₹<?= number_format((float) $booking['total_amount'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
