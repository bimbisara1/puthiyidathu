<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-moon-stars me-2"></i><?= $plan ? 'Edit Plan' : 'Add Monthly Pooja Plan' ?></h4>
    <a href="<?= site_url('admin/monthly-pooja') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="<?= $plan ? site_url('admin/monthly-pooja/' . $plan['id']) : site_url('admin/monthly-pooja') ?>" method="post">
            <?= csrf_field() ?>
            <?php if ($plan): ?>
                <input type="hidden" name="_method" value="PUT">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Plan Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= esc(old('name', $plan['name'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                    <input type="number" name="price" class="form-control" step="0.01" value="<?= esc(old('price', $plan['price'] ?? '')) ?>" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Schedule <span class="text-danger">*</span></label>
                    <input type="text" name="schedule" class="form-control" value="<?= esc(old('schedule', $plan['schedule'] ?? '')) ?>" placeholder="e.g. Every Monday" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" <?= old('is_active', $plan['is_active'] ?? '1') == '1' ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= old('is_active', $plan['is_active'] ?? '1') == '0' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"><?= esc(old('description', $plan['description'] ?? '')) ?></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i><?= $plan ? 'Update Plan' : 'Create Plan' ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
