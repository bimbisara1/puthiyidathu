<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-images me-2"></i>Gallery</h4>
    <a href="<?= site_url('admin/gallery/create-album') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Create Album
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
    <?php foreach ($albums as $album): ?>
    <div class="col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-title"><?= esc($album['title']) ?></h6>
                <?php if ($album['description']): ?>
                    <p class="card-text text-muted small"><?= esc($album['description']) ?></p>
                <?php endif; ?>
                <span class="badge bg-<?= $album['is_active'] ? 'success' : 'secondary' ?> mb-2">
                    <?= $album['is_active'] ? 'Active' : 'Inactive' ?>
                </span>
            </div>
            <div class="card-footer bg-white border-0 pt-0">
                <!-- Upload images form -->
                <form action="<?= site_url('admin/gallery/' . $album['id'] . '/upload') ?>" method="post" enctype="multipart/form-data" class="mb-2">
                    <?= csrf_field() ?>
                    <div class="input-group input-group-sm">
                        <input type="file" name="images[]" class="form-control form-control-sm" multiple accept="image/*">
                        <button type="submit" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-upload"></i>
                        </button>
                    </div>
                </form>
                <div class="d-flex gap-1">
                    <a href="<?= site_url('admin/gallery/' . $album['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary flex-fill">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="<?= site_url('admin/gallery/' . $album['id'] . '/delete') ?>"
                       class="btn btn-sm btn-outline-danger flex-fill"
                       onclick="return confirm('Delete this album and all its images?')">
                        <i class="bi bi-trash"></i> Delete
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <?php if (empty($albums)): ?>
    <div class="col-12">
        <div class="text-center py-5 text-muted">
            <i class="bi bi-images fs-1 d-block mb-2"></i>
            No albums yet. <a href="<?= site_url('admin/gallery/create-album') ?>">Create one</a>.
        </div>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
