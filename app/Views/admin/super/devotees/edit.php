<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Devotee</h4>
    <a href="<?= site_url('admin/devotees') ?>" class="btn btn-outline-secondary">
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
        <form action="<?= site_url('admin/devotees/' . $devotee['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= esc(old('name', $devotee['name'])) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= esc(old('sort_order', $devotee['sort_order'])) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"><?= esc(old('description', $devotee['description'])) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Image <?= $devotee['image'] ? '(current: <code>' . esc($devotee['image']) . '</code>)' : '' ?></label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if ($devotee['image']): ?>
                        <div class="mt-2">
                            <img src="<?= base_url('uploads/' . esc($devotee['image'])) ?>" alt="" height="60" class="rounded">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" <?= old('is_active', $devotee['is_active']) == '1' ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= old('is_active', $devotee['is_active']) == '0' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <?php if (!empty($vazhipads)): ?>
                <div class="col-12">
                    <label class="form-label">Assign Vazhipads</label>
                    <div class="row g-2">
                        <?php foreach ($vazhipads as $vazhipad): ?>
                        <div class="col-md-4 col-sm-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="vazhipad_ids[]"
                                       value="<?= $vazhipad['id'] ?>" id="vz_<?= $vazhipad['id'] ?>"
                                       <?= in_array($vazhipad['id'], $assignedIds) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="vz_<?= $vazhipad['id'] ?>">
                                    <?= esc($vazhipad['name']) ?> — ₹<?= number_format((float)$vazhipad['price'], 2) ?>
                                </label>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Update Devotee
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
