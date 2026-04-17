<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-people me-2"></i>My Devotees</h4>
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
        <?php if (empty($devotees)): ?>
            <div class="text-center text-muted py-4">No devotees have been assigned to your account yet.</div>
        <?php else: ?>
        <table class="table table-hover" id="devoteesTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($devotees as $i => $devotee): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <?php if ($devotee['image']): ?>
                            <img src="<?= base_url('uploads/' . esc($devotee['image'])) ?>" alt="" width="40" height="40" class="rounded-circle object-fit-cover">
                        <?php else: ?>
                            <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                <i class="bi bi-person text-white"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($devotee['name']) ?></td>
                    <td>
                        <span class="badge bg-<?= $devotee['is_active'] ? 'success' : 'secondary' ?>">
                            <?= $devotee['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= site_url('temple-admin/devotees/' . $devotee['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php $extraJs = '<script>$(document).ready(function(){ if($("#devoteesTable").length){ $("#devoteesTable").DataTable({ order: [[0,"asc"]] }); } });</script>'; ?>

<?= $this->endSection() ?>
