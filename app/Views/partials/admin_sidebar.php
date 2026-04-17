<?php
$currentUri = service('uri')->getPath();

/**
 * Helper: returns 'active' if the given path segment matches the current URI.
 */
function sidebarActive(string $segment): string
{
    $uri = service('uri')->getPath();
    return (strpos($uri, $segment) !== false) ? 'active' : '';
}

$role = session()->get('role');
$isSuperAdmin = ($role === 'super_admin');
?>

<aside class="admin-sidebar" id="admin-sidebar" aria-label="Admin navigation">

    <!-- Sidebar Brand -->
    <div class="sidebar-brand">
        <a href="<?= site_url('/') ?>" class="text-decoration-none d-flex align-items-center gap-2">
            <span style="font-size:1.3rem;">🕉</span>
            <h5 class="mb-0"><?= esc(temple_setting('site_name', 'Puthiyidathu Kshethram')) ?></h5>
        </a>
        <small style="color:rgba(255,255,255,0.4);font-size:0.75rem;display:block;margin-top:0.25rem;">
            <?= $isSuperAdmin ? 'Super Admin' : 'Temple Admin' ?>
        </small>
    </div>

    <!-- Navigation -->
    <nav class="mt-2">

        <!-- Core — always visible -->
        <p class="nav-section-title">Main</p>

        <?php if ($isSuperAdmin): ?>
            <a href="<?= site_url('admin') ?>"
               class="nav-link <?= sidebarActive('admin') && !sidebarActive('admin/') ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        <?php else: ?>
            <a href="<?= site_url('temple-admin') ?>"
               class="nav-link <?= sidebarActive('temple-admin') && !sidebarActive('temple-admin/') ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        <?php endif; ?>

        <a href="<?= site_url($isSuperAdmin ? 'admin/bookings' : 'temple-admin/bookings') ?>"
           class="nav-link <?= sidebarActive('bookings') ?>">
            <i class="bi bi-calendar-check"></i> Bookings
        </a>

        <a href="<?= site_url($isSuperAdmin ? 'admin/devotees' : 'temple-admin/devotees') ?>"
           class="nav-link <?= sidebarActive('devotees') ?>">
            <i class="bi bi-people"></i> Devotees
        </a>

        <?php if (! $isSuperAdmin): ?>
        <a href="<?= site_url('temple-admin/donations') ?>"
           class="nav-link <?= sidebarActive('donations') ?>">
            <i class="bi bi-heart"></i> Donations
        </a>
        <?php endif; ?>

        <a href="<?= site_url('admin/vazhipads') ?>"
           class="nav-link <?= sidebarActive('vazhipads') ?>">
            <i class="bi bi-flower1"></i> Vazhipads
        </a>

        <?php if ($isSuperAdmin): ?>

            <!-- Super Admin only sections -->
            <p class="nav-section-title">Management</p>

            <a href="<?= site_url('admin/temple-admins') ?>"
               class="nav-link <?= sidebarActive('temple-admins') ?>">
                <i class="bi bi-person-badge"></i> Temple Admins
            </a>

            <a href="<?= site_url('admin/donations') ?>"
               class="nav-link <?= sidebarActive('donations') ?>">
                <i class="bi bi-heart"></i> Donations
            </a>

            <a href="<?= site_url('admin/gallery') ?>"
               class="nav-link <?= sidebarActive('gallery') ?>">
                <i class="bi bi-images"></i> Gallery
            </a>

            <a href="<?= site_url('admin/monthly-pooja') ?>"
               class="nav-link <?= sidebarActive('monthly-pooja') ?>">
                <i class="bi bi-moon-stars"></i> Monthly Pooja
            </a>

            <p class="nav-section-title">Site</p>

            <a href="<?= site_url('admin/content') ?>"
               class="nav-link <?= sidebarActive('content') ?>">
                <i class="bi bi-file-earmark-text"></i> Content
            </a>

            <a href="<?= site_url('admin/reports') ?>"
               class="nav-link <?= sidebarActive('reports') ?>">
                <i class="bi bi-bar-chart-line"></i> Reports
            </a>

            <a href="<?= site_url('admin/settings') ?>"
               class="nav-link <?= sidebarActive('settings') ?>">
                <i class="bi bi-gear"></i> Settings
            </a>

        <?php endif; ?>

        <!-- Logout -->
        <p class="nav-section-title">Account</p>
        <a href="<?= site_url('logout') ?>"
           class="nav-link"
           data-confirm="Are you sure you want to log out?">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

    </nav>
</aside>
