<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-moon-stars me-2"></i>Monthly Pooja Plans</h4>
    <a href="<?= site_url('admin/monthly-pooja/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Plan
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
        <table class="table table-hover" id="plansTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Schedule</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($plans as $i => $plan): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($plan['name']) ?></td>
                    <td><?= esc($plan['schedule']) ?></td>
                    <td>₹<?= number_format((float)$plan['price'], 2) ?></td>
                    <td>
                        <span class="badge bg-<?= $plan['is_active'] ? 'success' : 'secondary' ?>">
                            <?= $plan['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= site_url('admin/monthly-pooja/' . $plan['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <?php if ($plan['is_active']): ?>
                        <a href="<?= site_url('admin/monthly-pooja/' . $plan['id'] . '/deactivate') ?>"
                           class="btn btn-sm btn-outline-warning me-1"
                           onclick="return confirm('Deactivate this plan?')">
                            <i class="bi bi-pause-circle"></i>
                        </a>
                        <?php endif; ?>
                        <a href="<?= site_url('admin/monthly-pooja/' . $plan['id'] . '/delete') ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this plan?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $extraJs = '<script>$(document).ready(function(){ $("#plansTable").DataTable({ order: [[1,"asc"]] }); });</script>'; ?>

<?= $this->endSection() ?>
