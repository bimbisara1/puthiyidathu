<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-chat-quote me-2"></i>Manage Testimonials</h4>
    <div class="btn-group">
        <a href="<?= site_url('admin/content/sliders') ?>" class="btn btn-outline-secondary btn-sm">Sliders</a>
        <a href="<?= site_url('admin/content/events') ?>" class="btn btn-outline-secondary btn-sm">Events</a>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Add Testimonial Form -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-3">
        <h6 class="mb-0">Add New Testimonial</h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('admin/content/testimonials/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="Devotee name" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Designation / Location</label>
                    <input type="text" name="subtitle" class="form-control" placeholder="e.g. Thrissur">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
                <div class="col-12">
                    <label class="form-label">Testimonial <span class="text-danger">*</span></label>
                    <textarea name="content" class="form-control" rows="3" required></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Add Testimonial
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Testimonials List -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <?php if (empty($testimonials)): ?>
            <div class="text-center py-4 text-muted">
                <i class="bi bi-chat-quote fs-2 d-block mb-2"></i>
                No testimonials yet.
            </div>
        <?php else: ?>
            <table class="table table-hover" id="testimonialsTable">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Testimonial</th>
                        <th>Sort</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($testimonials as $t): ?>
                    <tr>
                        <td><?= esc($t['title']) ?></td>
                        <td><?= esc($t['subtitle'] ?? '—') ?></td>
                        <td><?= esc(mb_substr($t['content'] ?? '', 0, 80)) ?>...</td>
                        <td><?= esc($t['sort_order']) ?></td>
                        <td>
                            <a href="<?= site_url('admin/content/testimonials/' . $t['id'] . '/delete') ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this testimonial?')">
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
