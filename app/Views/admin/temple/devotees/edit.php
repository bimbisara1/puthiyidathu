<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Devotee</h4>
    <a href="<?= site_url('temple-admin/devotees') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= esc(session()->getFlashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="mb-0"><?= esc($devotee['name']) ?></h6>
                <small class="text-muted">You can update the description and active status only.</small>
            </div>
            <div class="card-body">
                <form method="post" action="<?= site_url('temple-admin/devotees/' . $devotee['id']) ?>">
                    <?= csrf_field() ?>

                    <!-- Devotee image (read-only display) -->
                    <?php if ($devotee['image']): ?>
                    <div class="mb-3 text-center">
                        <img src="<?= base_url('uploads/' . esc($devotee['image'])) ?>" alt="<?= esc($devotee['name']) ?>" class="rounded" style="max-height:120px;">
                    </div>
                    <?php endif; ?>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="5"><?= esc(old('description', $devotee['description'] ?? '')) ?></textarea>
                    </div>

                    <!-- Active Status -->
                    <div class="mb-4">
                        <label class="form-label d-block">Status</label>
                        <!-- Hidden fallback so unchecked sends 0 -->
                        <input type="hidden" name="is_active" value="0">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                                <?= old('is_active', $devotee['is_active']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Save Changes
                        </button>
                        <a href="<?= site_url('temple-admin/devotees') ?>" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
