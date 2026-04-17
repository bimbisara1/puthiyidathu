<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-flower1 me-2"></i>Vazhipads</h4>
    <a href="<?= site_url('admin/vazhipads/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Vazhipad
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

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-hover" id="vazhipadsTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Timing</th>
                    <th>Max Slots/Day</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vazhipads as $i => $vazhipad): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <?php if ($vazhipad['image']): ?>
                            <img src="<?= base_url('uploads/' . esc($vazhipad['image'])) ?>" alt="" width="40" height="40" class="rounded object-fit-cover">
                        <?php else: ?>
                            <div class="rounded bg-secondary d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                <i class="bi bi-flower1 text-white"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($vazhipad['name']) ?></td>
                    <td>₹<?= number_format((float)$vazhipad['price'], 2) ?></td>
                    <td><?= esc($vazhipad['timing'] ?? '—') ?></td>
                    <td><?= esc($vazhipad['max_slots_per_day']) ?></td>
                    <td>
                        <span class="badge bg-<?= $vazhipad['is_available'] ? 'success' : 'secondary' ?>">
                            <?= $vazhipad['is_available'] ? 'Available' : 'Unavailable' ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= site_url('admin/vazhipads/' . $vazhipad['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="<?= site_url('admin/vazhipads/' . $vazhipad['id'] . '/delete') ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this vazhipad?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $extraJs = '<script>$(document).ready(function(){ $("#vazhipadsTable").DataTable({ order: [[2,"asc"]] }); });</script>'; ?>

<?= $this->endSection() ?>
