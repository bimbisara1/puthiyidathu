<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-images me-2"></i>Manage Sliders</h4>
    <div class="btn-group">
        <a href="<?= site_url('admin/content/testimonials') ?>" class="btn btn-outline-secondary btn-sm">Testimonials</a>
        <a href="<?= site_url('admin/content/events') ?>" class="btn btn-outline-secondary btn-sm">Events</a>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Add Slider Form -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-3">
        <h6 class="mb-0">Add New Slider</h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('admin/content/sliders/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Link URL</label>
                    <input type="text" name="link" class="form-control" placeholder="https://...">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-plus-lg me-1"></i>Add Slider
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Sliders List -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <?php if (empty($sliders)): ?>
            <div class="text-center py-4 text-muted">
                <i class="bi bi-images fs-2 d-block mb-2"></i>
                No sliders yet.
                <?php if (!\Config\Database::connect()->tableExists('content_items')): ?>
                    <div class="alert alert-warning mt-3">
                        <strong>Note:</strong> The <code>content_items</code> table does not exist yet.
                        Please run the migration: <code>php spark migrate</code>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <table class="table table-hover" id="slidersTable">
                <thead class="table-light">
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Subtitle</th>
                        <th>Sort</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sliders as $slider): ?>
                    <tr>
                        <td>
                            <?php if ($slider['image']): ?>
                                <img src="<?= base_url('uploads/' . esc($slider['image'])) ?>" alt="" height="40" class="rounded">
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($slider['title']) ?></td>
                        <td><?= esc($slider['subtitle'] ?? '—') ?></td>
                        <td><?= esc($slider['sort_order']) ?></td>
                        <td>
                            <a href="<?= site_url('admin/content/sliders/' . $slider['id'] . '/delete') ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this slider?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
