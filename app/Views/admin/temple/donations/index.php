<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-heart me-2"></i>Donations</h4>
    <a href="<?= site_url('temple-admin/donations/create') ?>" class="btn btn-warning">
        <i class="bi bi-plus-lg me-1"></i>Record Cash Donation
    </a>
</div>

<?= $this->include('partials/alerts') ?>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">From Date</label>
                <input type="date" name="date_from" class="form-control form-control-sm"
                       value="<?= esc($filters['dateFrom'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">To Date</label>
                <input type="date" name="date_to" class="form-control form-control-sm"
                       value="<?= esc($filters['dateTo'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <?php foreach (['pending','completed','failed','refunded'] as $s): ?>
                    <option value="<?= $s ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>>
                        <?= ucfirst($s) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
            </div>
            <div class="col-md-1">
                <a href="<?= site_url('temple-admin/donations') ?>" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($donations)): ?>
            <div class="text-center text-muted py-5">No donations found.</div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="donationsTable">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Reference</th>
                        <th>Donor Name</th>
                        <th>Phone</th>
                        <th>Purpose</th>
                        <th class="text-end">Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th class="pe-3">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($donations as $d): ?>
                    <?php
                    $sc = match($d['status']) {
                        'completed' => 'success',
                        'pending'   => 'warning',
                        'failed'    => 'danger',
                        'refunded'  => 'secondary',
                        default     => 'secondary',
                    };
                    ?>
                    <tr>
                        <td class="ps-3"><code><?= esc($d['reference']) ?></code></td>
                        <td><?= esc($d['donor_name']) ?></td>
                        <td><?= esc($d['donor_phone'] ?? '—') ?></td>
                        <td><?= esc($d['purpose'] ?? '—') ?></td>
                        <td class="text-end fw-semibold">₹<?= number_format((float) $d['amount'], 2) ?></td>
                        <td>
                            <span class="badge bg-<?= $d['payment_gateway'] === 'cash' ? 'secondary' : 'info' ?>">
                                <?= esc(ucfirst($d['payment_gateway'] ?? 'online')) ?>
                            </span>
                        </td>
                        <td><span class="badge bg-<?= $sc ?>"><?= ucfirst(esc($d['status'])) ?></span></td>
                        <td class="pe-3 text-muted small"><?= esc(date('d M Y', strtotime($d['created_at']))) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php $extraJs = '<script>$(document).ready(function(){ if($("#donationsTable").length){ $("#donationsTable").DataTable({ order: [[7,"desc"]] }); } });</script>'; ?>

<?= $this->endSection() ?>
