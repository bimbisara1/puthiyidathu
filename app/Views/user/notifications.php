<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header py-4" style="background: linear-gradient(135deg, #7B1E1E 0%, #C96A2B 100%);">
    <div class="container">
        <h1 class="text-white mb-1" style="font-family: 'Cinzel', serif;">Notifications</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-warning">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>" class="text-warning">Dashboard</a></li>
                <li class="breadcrumb-item active text-white-50">Notifications</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <?= $this->include('partials/alerts') ?>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-bell me-2" style="color:#7B1E1E;"></i>
                            Notifications
                            <?php if (! empty($unreadCount) && $unreadCount > 0): ?>
                                <span class="badge rounded-pill ms-1"
                                      style="background:#7B1E1E;font-size:0.7rem;">
                                    <?= (int) $unreadCount ?>
                                </span>
                            <?php endif; ?>
                        </h5>

                        <?php if (! empty($notifications)): ?>
                            <form action="<?= site_url('notifications/read-all') ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-check-all me-1"></i> Mark All Read
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <div class="card-body p-0">

                        <?php if (empty($notifications)): ?>
                            <!-- Empty State -->
                            <div class="text-center py-5">
                                <i class="bi bi-bell-slash fs-1 d-block mb-3 opacity-50" style="color:#7B1E1E;"></i>
                                <h5 class="text-muted">No notifications</h5>
                                <p class="text-muted mb-0">
                                    You're all caught up! Notifications about your bookings and donations will appear here.
                                </p>
                            </div>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($notifications as $notification): ?>
                                    <?php
                                    // Map notification type to Bootstrap icon and colour
                                    $typeMap = [
                                        'booking_confirmed' => ['icon' => 'calendar-check',    'color' => '#7B1E1E'],
                                        'booking_approved'  => ['icon' => 'check-circle',       'color' => '#198754'],
                                        'booking_rejected'  => ['icon' => 'x-circle',           'color' => '#dc3545'],
                                        'donation_received' => ['icon' => 'heart',              'color' => '#D4AF37'],
                                        'payment_success'   => ['icon' => 'credit-card',        'color' => '#198754'],
                                        'payment_failed'    => ['icon' => 'credit-card-2-back', 'color' => '#dc3545'],
                                        'info'              => ['icon' => 'info-circle',         'color' => '#0dcaf0'],
                                        'warning'           => ['icon' => 'exclamation-triangle','color' => '#ffc107'],
                                    ];
                                    $t = $typeMap[$notification['type']] ?? ['icon' => 'bell', 'color' => '#6c757d'];
                                    $isUnread = ! (bool) $notification['is_read'];
                                    ?>
                                    <li class="list-group-item border-0 border-bottom py-3 px-3
                                               <?= $isUnread ? 'bg-light' : '' ?>">
                                        <div class="d-flex gap-3 align-items-start">
                                            <!-- Type Icon -->
                                            <div class="flex-shrink-0 mt-1">
                                                <span class="rounded-circle d-flex align-items-center justify-content-center"
                                                      style="width:40px;height:40px;background:<?= $t['color'] ?>22;">
                                                    <i class="bi bi-<?= $t['icon'] ?>"
                                                       style="color:<?= $t['color'] ?>;font-size:1.1rem;"></i>
                                                </span>
                                            </div>

                                            <!-- Content -->
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                                    <div>
                                                        <p class="mb-1 fw-semibold <?= $isUnread ? '' : 'text-muted' ?>">
                                                            <?= esc($notification['title']) ?>
                                                            <?php if ($isUnread): ?>
                                                                <span class="badge rounded-pill ms-1"
                                                                      style="background:#7B1E1E;font-size:0.65rem;">New</span>
                                                            <?php endif; ?>
                                                        </p>
                                                        <p class="mb-1 text-muted small">
                                                            <?= esc($notification['message']) ?>
                                                        </p>
                                                        <?php if (! empty($notification['link'])): ?>
                                                            <a href="<?= esc($notification['link']) ?>"
                                                               class="small" style="color:#7B1E1E;">
                                                                View details <i class="bi bi-arrow-right ms-1"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="text-end flex-shrink-0">
                                                        <div class="text-muted small mb-2">
                                                            <?= esc(date('d M Y, g:i a', strtotime($notification['created_at']))) ?>
                                                        </div>
                                                        <?php if ($isUnread): ?>
                                                            <form action="<?= site_url('notifications/' . (int) $notification['id'] . '/read') ?>"
                                                                  method="post" class="d-inline">
                                                                <?= csrf_field() ?>
                                                                <button type="submit"
                                                                        class="btn btn-sm btn-outline-secondary"
                                                                        title="Mark as read">
                                                                    <i class="bi bi-check2 me-1"></i> Mark Read
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <!-- Pagination placeholder -->
                            <?php if (! empty($pager)): ?>
                                <div class="d-flex justify-content-center py-3">
                                    <?= $pager->links() ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
