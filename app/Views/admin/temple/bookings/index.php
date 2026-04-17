<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Bookings</h4>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= esc(session()->getFlashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">From Date</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="<?= esc($filters['dateFrom'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">To Date</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="<?= esc($filters['dateTo'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <?php foreach (['pending', 'approved', 'rejected', 'completed', 'cancelled'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
            </div>
            <div class="col-md-1">
                <a href="<?= site_url('temple-admin/bookings') ?>" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <?php if (empty($bookings)): ?>
            <div class="text-center text-muted py-4">No bookings found for your assigned devotees.</div>
        <?php else: ?>
        <table class="table table-hover" id="bookingsTable">
            <thead class="table-light">
                <tr>
                    <th>Reference</th>
                    <th>User</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Booking Date</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><code><?= esc($booking['reference']) ?></code></td>
                    <td>
                        <?= esc($booking['user_name'] ?? 'N/A') ?>
                        <div class="text-muted small"><?= esc($booking['user_email'] ?? '') ?></div>
                    </td>
                    <td>₹<?= number_format((float) $booking['total_amount'], 2) ?></td>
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
                    <td><?= esc(date('d M Y', strtotime($booking['created_at']))) ?></td>
                    <td>
                        <a href="<?= site_url('temple-admin/bookings/' . $booking['id']) ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php $extraJs = '<script>$(document).ready(function(){ if($("#bookingsTable").length){ $("#bookingsTable").DataTable({ order: [[5,"desc"]] }); } });</script>'; ?>

<?= $this->endSection() ?>
