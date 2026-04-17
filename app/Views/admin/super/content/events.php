<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Manage Events & News</h4>
    <div class="btn-group">
        <a href="<?= site_url('admin/content/sliders') ?>" class="btn btn-outline-secondary btn-sm">Sliders</a>
        <a href="<?= site_url('admin/content/testimonials') ?>" class="btn btn-outline-secondary btn-sm">Testimonials</a>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Add Event Form -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-3">
        <h6 class="mb-0">Add New Event / News</h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('admin/content/events/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Event Date</label>
                    <input type="date" name="event_date" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-12">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Add Event
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Events List -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <?php if (empty($events)): ?>
            <div class="text-center py-4 text-muted">
                <i class="bi bi-calendar-event fs-2 d-block mb-2"></i>
                No events yet.
            </div>
        <?php else: ?>
            <table class="table table-hover" id="eventsTable">
                <thead class="table-light">
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Event Date</th>
                        <th>Sort</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event): ?>
                    <tr>
                        <td>
                            <?php if ($event['image']): ?>
                                <img src="<?= base_url('uploads/' . esc($event['image'])) ?>" alt="" height="40" class="rounded">
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($event['title']) ?></td>
                        <td><?= $event['event_date'] ? esc(date('d M Y', strtotime($event['event_date']))) : '—' ?></td>
                        <td><?= esc($event['sort_order']) ?></td>
                        <td>
                            <a href="<?= site_url('admin/content/events/' . $event['id'] . '/delete') ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this event?')">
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
