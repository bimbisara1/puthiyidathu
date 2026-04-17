<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-heart me-2"></i>Record Cash Donation</h4>
    <a href="<?= site_url('temple-admin/donations') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<?= $this->include('partials/alerts') ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0">Walk-in / Cash Donation</h6>
                <small class="text-muted">Record a donation received directly at the temple</small>
            </div>
            <div class="card-body">
                <form action="<?= site_url('temple-admin/donations') ?>" method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Donor Name <span class="text-danger">*</span></label>
                        <input type="text" name="donor_name" class="form-control"
                               value="<?= esc(old('donor_name')) ?>"
                               placeholder="Full name of donor" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="tel" name="donor_phone" class="form-control"
                               value="<?= esc(old('donor_phone')) ?>"
                               placeholder="+91 XXXXX XXXXX">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="donor_email" class="form-control"
                               value="<?= esc(old('donor_email')) ?>"
                               placeholder="donor@example.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Amount (₹) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-currency-rupee"></i></span>
                            <input type="number" name="amount" class="form-control"
                                   value="<?= esc(old('amount')) ?>"
                                   min="1" step="1" placeholder="Enter amount" required>
                        </div>
                        <!-- Quick presets -->
                        <div class="mt-2 d-flex flex-wrap gap-2">
                            <?php foreach ([101, 251, 501, 1001, 5001] as $preset): ?>
                            <button type="button" class="btn btn-sm btn-outline-secondary preset-btn"
                                    data-amount="<?= $preset ?>">₹<?= number_format($preset) ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Purpose</label>
                        <select name="purpose" class="form-select">
                            <option value="General Donation">General Donation</option>
                            <option value="Temple Renovation">Temple Renovation</option>
                            <option value="Festival Celebration">Festival Celebration</option>
                            <option value="Daily Pooja">Daily Pooja</option>
                            <option value="Annadanam">Annadanam</option>
                        </select>
                    </div>

                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle me-2"></i>
                        Cash donations are automatically marked as <strong>Completed</strong>.
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="<?= site_url('temple-admin/donations') ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-warning px-4">
                            <i class="bi bi-check2-circle me-2"></i>Record Donation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.preset-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.querySelector('input[name="amount"]').value = this.dataset.amount;
    });
});
</script>

<?= $this->endSection() ?>
