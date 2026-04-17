<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-person-badge me-2"></i>Temple Admins</h4>
    <a href="<?= site_url('admin/temple-admins/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Temple Admin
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
        <table class="table table-hover" id="adminsTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Last Login</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($admins as $i => $admin): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($admin['name']) ?></td>
                    <td><?= esc($admin['email']) ?></td>
                    <td><?= esc($admin['phone'] ?? '—') ?></td>
                    <td>
                        <span class="badge bg-<?= $admin['is_active'] ? 'success' : 'secondary' ?>">
                            <?= $admin['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </td>
                    <td><?= $admin['last_login_at'] ? esc(date('d M Y H:i', strtotime($admin['last_login_at']))) : '—' ?></td>
                    <td>
                        <a href="<?= site_url('admin/temple-admins/' . $admin['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <?php if ($admin['is_active']): ?>
                        <a href="<?= site_url('admin/temple-admins/' . $admin['id'] . '/deactivate') ?>"
                           class="btn btn-sm btn-outline-warning me-1"
                           onclick="return confirm('Deactivate this admin?')">
                            <i class="bi bi-pause-circle"></i>
                        </a>
                        <?php endif; ?>
                        <a href="<?= site_url('admin/temple-admins/' . $admin['id'] . '/delete') ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this admin permanently?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $extraJs = '<script>$(document).ready(function(){ $("#adminsTable").DataTable({ order: [[1,"asc"]] }); });</script>'; ?>

<?= $this->endSection() ?>
