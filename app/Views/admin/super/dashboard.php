<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h4>
    <span class="text-muted small">Welcome back, Super Admin</span>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 p-3">
                    <i class="bi bi-currency-rupee fs-4 text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Revenue</div>
                    <div class="fw-bold fs-5">₹<?= number_format((float)$totalRevenue, 2) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-calendar-check fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Bookings</div>
                    <div class="fw-bold fs-5"><?= number_format((int)$totalBookings) ?></div>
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
                    <div class="text-muted small">Total Users</div>
                    <div class="fw-bold fs-5"><?= number_format((int)$totalUsers) ?></div>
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
                    <div class="fw-bold fs-5"><?= number_format((int)$pendingApprovals) ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0">Monthly Revenue (Last 12 Months)</h6>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0">Monthly Bookings</h6>
            </div>
            <div class="card-body">
                <canvas id="bookingsChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Recent Bookings</h6>
        <a href="<?= site_url('admin/bookings') ?>" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="recentBookingsTable">
                <thead class="table-light">
                    <tr>
                        <th>Reference</th>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentBookings as $booking): ?>
                    <tr>
                        <td><code><?= esc($booking['reference']) ?></code></td>
                        <td><?= esc($booking['user_name'] ?? 'N/A') ?></td>
                        <td>₹<?= number_format((float)$booking['total_amount'], 2) ?></td>
                        <td>
                            <?php
                            $statusClass = match($booking['status']) {
                                'approved'  => 'success',
                                'pending'   => 'warning',
                                'rejected'  => 'danger',
                                'completed' => 'info',
                                default     => 'secondary',
                            };
                            ?>
                            <span class="badge bg-<?= $statusClass ?>"><?= esc(ucfirst($booking['status'])) ?></span>
                        </td>
                        <td><?= esc(date('d M Y', strtotime($booking['booking_date']))) ?></td>
                        <td>
                            <a href="<?= site_url('admin/bookings/' . $booking['id']) ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?php $extraJs = <<<JS
<script>
$(document).ready(function() {
    // Initialize DataTable for recent bookings
    $('#recentBookingsTable').DataTable({
        paging: false,
        searching: false,
        info: false,
        order: []
    });

    // Load chart data via AJAX
    $.getJSON(BASE_URL + 'admin/chart-data', function(data) {
        // Revenue Line Chart
        var revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: data.months,
                datasets: [{
                    label: 'Revenue (₹)',
                    data: data.revenue,
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: v => '₹' + v.toLocaleString() } }
                }
            }
        });

        // Bookings Bar Chart
        var bookingsCtx = document.getElementById('bookingsChart').getContext('2d');
        new Chart(bookingsCtx, {
            type: 'bar',
            data: {
                labels: data.months,
                datasets: [{
                    label: 'Bookings',
                    data: data.bookingCounts,
                    backgroundColor: 'rgba(13, 110, 253, 0.7)',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    });
});
</script>
JS;
?>
