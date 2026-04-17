<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-heart me-2"></i>Donation: <?= esc($donation['reference']) ?></h4>
    <a href="<?= site_url('admin/donations') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0">Donation Details</h6>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted small">Reference</dt>
                    <dd class="col-7"><code><?= esc($donation['reference']) ?></code></dd>

                    <dt class="col-5 text-muted small">Amount</dt>
                    <dd class="col-7 fw-bold fs-5">₹<?= number_format((float)$donation['amount'], 2) ?></dd>

                    <dt class="col-5 text-muted small">Purpose</dt>
                    <dd class="col-7"><?= esc($donation['purpose'] ?? '—') ?></dd>

                    <dt class="col-5 text-muted small">Status</dt>
                    <dd class="col-7">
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
                    </dd>

                    <dt class="col-5 text-muted small">Gateway</dt>
                    <dd class="col-7"><?= esc($donation['payment_gateway'] ?? '—') ?></dd>

                    <dt class="col-5 text-muted small">Transaction ID</dt>
                    <dd class="col-7"><code><?= esc($donation['gateway_transaction_id'] ?? '—') ?></code></dd>

                    <dt class="col-5 text-muted small">Date</dt>
                    <dd class="col-7"><?= esc(date('d M Y H:i', strtotime($donation['created_at']))) ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0">Donor Details</h6>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-4 text-muted small">Name</dt>
                    <dd class="col-8"><?= esc($donation['donor_name']) ?></dd>

                    <dt class="col-4 text-muted small">Email</dt>
                    <dd class="col-8"><?= esc($donation['donor_email'] ?? '—') ?></dd>

                    <dt class="col-4 text-muted small">Phone</dt>
                    <dd class="col-8"><?= esc($donation['donor_phone'] ?? '—') ?></dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
