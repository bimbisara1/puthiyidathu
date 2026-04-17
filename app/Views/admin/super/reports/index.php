<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-bar-chart-line me-2"></i>Reports</h4>
</div>

<div class="row g-4">

    <!-- Bookings Report -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Bookings Report</h6>
            </div>
            <div class="card-body">
                <form method="get" action="<?= site_url('admin/reports/bookings/export-pdf') ?>" id="bookingsReportForm">
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small">From Date</label>
                            <input type="date" name="date_from" class="form-control form-control-sm" id="bk_date_from">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">To Date</label>
                            <input type="date" name="date_to" class="form-control form-control-sm" id="bk_date_to">
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">All Statuses</option>
                                <?php foreach (['pending','approved','rejected','completed','cancelled'] as $s): ?>
                                    <option value="<?= $s ?>"><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" formaction="<?= site_url('admin/reports/bookings/export-pdf') ?>" class="btn btn-danger btn-sm">
                            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
                        </button>
                        <button type="submit" formaction="<?= site_url('admin/reports/bookings/export-excel') ?>" class="btn btn-success btn-sm">
                            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export Excel/CSV
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Donations Report -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0"><i class="bi bi-heart me-2"></i>Donations Report</h6>
            </div>
            <div class="card-body">
                <form method="get" action="<?= site_url('admin/reports/donations/export-pdf') ?>">
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small">From Date</label>
                            <input type="date" name="date_from" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">To Date</label>
                            <input type="date" name="date_to" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">All Statuses</option>
                                <?php foreach (['pending','completed','failed','refunded'] as $s): ?>
                                    <option value="<?= $s ?>"><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" formaction="<?= site_url('admin/reports/donations/export-pdf') ?>" class="btn btn-danger btn-sm">
                            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
                        </button>
                        <button type="submit" formaction="<?= site_url('admin/reports/donations/export-excel') ?>" class="btn btn-success btn-sm">
                            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export Excel/CSV
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
