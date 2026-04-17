<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-receipt me-2"></i>Booking: <?= esc($booking['reference']) ?></h4>
    <a href="<?= site_url('temple-admin/bookings') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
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

<div class="row g-3">
    <!-- Booking Info -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0">Booking Details</h6>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted small">Reference</dt>
                    <dd class="col-7"><code><?= esc($booking['reference']) ?></code></dd>

                    <dt class="col-5 text-muted small">Status</dt>
                    <dd class="col-7">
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
                    </dd>

                    <dt class="col-5 text-muted small">Total</dt>
                    <dd class="col-7 fw-bold">₹<?= number_format((float) $booking['total_amount'], 2) ?></dd>

                    <dt class="col-5 text-muted small">Booking Date</dt>
                    <dd class="col-7"><?= esc(date('d M Y', strtotime($booking['booking_date']))) ?></dd>

                    <dt class="col-5 text-muted small">Created</dt>
                    <dd class="col-7"><?= esc(date('d M Y H:i', strtotime($booking['created_at']))) ?></dd>

                    <?php if ($booking['notes']): ?>
                    <dt class="col-5 text-muted small">Notes</dt>
                    <dd class="col-7"><?= esc($booking['notes']) ?></dd>
                    <?php endif; ?>
                </dl>
            </div>
        </div>

        <!-- User Info -->
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0">User Details</h6>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-4 text-muted small">Name</dt>
                    <dd class="col-8"><?= esc($booking['user_name'] ?? 'N/A') ?></dd>

                    <dt class="col-4 text-muted small">Email</dt>
                    <dd class="col-8"><?= esc($booking['user_email'] ?? '—') ?></dd>

                    <dt class="col-4 text-muted small">Phone</dt>
                    <dd class="col-8"><?= esc($booking['user_phone'] ?? '—') ?></dd>
                </dl>
            </div>
        </div>

        <!-- Approve / Reject Actions (pending only) -->
        <?php if ($booking['status'] === 'pending'): ?>
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body d-flex gap-2">
                <a href="<?= site_url('temple-admin/bookings/' . $booking['id'] . '/approve') ?>"
                   class="btn btn-success flex-fill"
                   onclick="return confirm('Approve this booking?')">
                    <i class="bi bi-check-circle me-1"></i>Approve
                </a>
                <a href="<?= site_url('temple-admin/bookings/' . $booking['id'] . '/reject') ?>"
                   class="btn btn-danger flex-fill"
                   onclick="return confirm('Reject this booking?')">
                    <i class="bi bi-x-circle me-1"></i>Reject
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Booking Items -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0">Booking Items</h6>
            </div>
            <div class="card-body p-0">
                <?php foreach ($items as $item): ?>
                <div class="border-bottom p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong><?= esc($item['vazhipad_name'] ?? 'N/A') ?></strong>
                            <?php if ($item['devotee_name']): ?>
                                <span class="text-muted ms-2">— <?= esc($item['devotee_name']) ?></span>
                            <?php endif; ?>
                            <div class="text-muted small mt-1">
                                Date: <?= esc(date('d M Y', strtotime($item['item_date']))) ?>
                                <?php if ($item['time_slot']): ?>
                                    | Slot: <?= esc($item['time_slot']) ?>
                                <?php endif; ?>
                                | Qty: <?= esc($item['quantity']) ?>
                            </div>
                        </div>
                        <div class="text-end">
                            <strong>₹<?= number_format((float) $item['unit_price'] * $item['quantity'], 2) ?></strong>
                        </div>
                    </div>

                    <?php if (!empty($item['offerings'])): ?>
                    <div class="mt-2">
                        <small class="text-muted fw-semibold">Offerings / Beneficiaries:</small>
                        <table class="table table-sm table-bordered mt-1 mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="small">Name</th>
                                    <th class="small">Nakshatra (ML)</th>
                                    <th class="small">Nakshatra (EN)</th>
                                    <th class="small">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($item['offerings'] as $offering): ?>
                                <tr>
                                    <td class="small"><?= esc($offering['beneficiary_name']) ?></td>
                                    <td class="small"><?= esc($offering['janma_nakshatra']) ?></td>
                                    <td class="small"><?= esc($offering['nakshatra_en']) ?></td>
                                    <td class="small"><?= esc(date('d M Y', strtotime($offering['offering_date']))) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
