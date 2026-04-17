<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-heart me-2"></i>Donations</h4>
</div>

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
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <?php foreach (['pending','completed','failed','refunded'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Purpose</label>
                <input type="text" name="purpose" class="form-control form-control-sm" value="<?= esc($filters['purpose'] ?? '') ?>" placeholder="Search purpose...">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-hover" id="donationsTable">
            <thead class="table-light">
                <tr>
                    <th>Reference</th>
                    <th>Donor</th>
                    <th>Amount</th>
                    <th>Purpose</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($donations as $donation): ?>
                <tr>
                    <td><code><?= esc($donation['reference']) ?></code></td>
                    <td>
                        <?= esc($donation['donor_name']) ?>
                        <?php if ($donation['donor_email']): ?>
                            <div class="text-muted small"><?= esc($donation['donor_email']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td>₹<?= number_format((float)$donation['amount'], 2) ?></td>
                    <td><?= esc($donation['purpose'] ?? '—') ?></td>
                    <td>
                        <?php
                        $statusClass = match($donation['status']) {
                            'completed' => 'success',
                            'pending'   => 'warning',
                            'failed'    => 'danger',
                            'refunded'  => 'info',
                            default     => 'secondary',
                        };
                        ?>
                        <span class="badge bg-<?= $statusClass ?>"><?= esc(ucfirst($donation['status'])) ?></span>
                    </td>
                    <td><?= esc(date('d M Y', strtotime($donation['created_at']))) ?></td>
                    <td>
                        <a href="<?= site_url('admin/donations/' . $donation['id']) ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $extraJs = '<script>$(document).ready(function(){ $("#donationsTable").DataTable({ order: [[5,"desc"]] }); });</script>'; ?>

<?= $this->endSection() ?>
