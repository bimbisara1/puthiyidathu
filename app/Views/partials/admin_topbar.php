<header class="admin-topbar">

    <!-- Left: Hamburger + Breadcrumb -->
    <div class="d-flex align-items-center gap-3">

        <!-- Sidebar Toggle (mobile) -->
        <button id="sidebar-toggle"
                class="btn btn-sm btn-outline-secondary d-lg-none"
                aria-label="Toggle sidebar"
                aria-expanded="false"
                aria-controls="admin-sidebar">
            <i class="bi bi-list fs-5"></i>
        </button>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="<?= site_url('admin') ?>" style="color:var(--color-primary);text-decoration:none;">
                        <i class="bi bi-house-door"></i>
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <?= esc($breadcrumb ?? 'Dashboard') ?>
                </li>
            </ol>
        </nav>

    </div>

    <!-- Right: Notifications + User -->
    <div class="d-flex align-items-center gap-3">

        <!-- Walk-in Booking Quick Button -->
        <a href="<?= site_url('temple-admin/bookings/create') ?>"
           class="btn btn-sm text-white d-none d-md-inline-flex align-items-center gap-1"
           style="background:linear-gradient(90deg,#D4AF37,#C96A2B);"
           title="Create Walk-in Booking">
            <i class="bi bi-calendar-plus"></i>
            <span class="d-none d-lg-inline">Walk-in Booking</span>
        </a>

        <!-- Notification Bell -->
        <a href="<?= site_url('notifications') ?>"
           class="notification-bell text-decoration-none position-relative"
           aria-label="Notifications">
            <i class="bi bi-bell fs-5" style="color:var(--color-text-muted);"></i>
            <span class="notification-badge"
                  id="notif-count-badge"
                  data-logged-in="1"
                  style="display:none;">0</span>
        </a>

        <!-- User Dropdown -->
        <div class="dropdown">
            <button class="btn btn-sm d-flex align-items-center gap-2 border-0 p-0"
                    id="adminUserDropdown"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-haspopup="true">
                <!-- Avatar: initials -->
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:36px;height:36px;background:var(--color-primary);color:#fff;font-weight:700;font-size:0.875rem;flex-shrink:0;">
                    <?= esc(strtoupper(substr(session()->get('user_name') ?? 'A', 0, 1))) ?>
                </div>
                <span class="d-none d-md-inline" style="font-size:0.875rem;font-weight:500;color:var(--color-text);">
                    <?= esc(session()->get('user_name') ?? 'Admin') ?>
                </span>
                <i class="bi bi-chevron-down" style="font-size:0.7rem;color:var(--color-text-muted);"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="adminUserDropdown">
                <li>
                    <span class="dropdown-item-text text-muted" style="font-size:0.8rem;">
                        <?= esc(session()->get('user_email') ?? '') ?>
                    </span>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="<?= site_url('profile') ?>">
                        <i class="bi bi-person me-2"></i>Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item text-danger" href="<?= site_url('logout') ?>">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </a>
                </li>
            </ul>
        </div>

    </div>

</header>
