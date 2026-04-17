<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Vazhipad</h4>
    <a href="<?= site_url('admin/vazhipads') ?>" class="btn btn-outline-secondary">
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
        <form action="<?= site_url('admin/vazhipads/' . $vazhipad['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= esc(old('name', $vazhipad['name'])) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                    <input type="number" name="price" class="form-control" step="0.01" value="<?= esc(old('price', $vazhipad['price'])) ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"><?= esc(old('description', $vazhipad['description'])) ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Timing</label>
                    <input type="text" name="timing" class="form-control" value="<?= esc(old('timing', $vazhipad['timing'])) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Max Slots Per Day</label>
                    <input type="number" name="max_slots_per_day" class="form-control" value="<?= esc(old('max_slots_per_day', $vazhipad['max_slots_per_day'])) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= esc(old('sort_order', $vazhipad['sort_order'])) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if ($vazhipad['image']): ?>
                        <div class="mt-2">
                            <img src="<?= base_url('uploads/' . esc($vazhipad['image'])) ?>" alt="" height="60" class="rounded">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Availability</label>
                    <select name="is_available" class="form-select">
                        <option value="1" <?= old('is_available', $vazhipad['is_available']) == '1' ? 'selected' : '' ?>>Available</option>
                        <option value="0" <?= old('is_available', $vazhipad['is_available']) == '0' ? 'selected' : '' ?>>Unavailable</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Update Vazhipad
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
