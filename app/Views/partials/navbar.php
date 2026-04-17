<nav class="navbar navbar-expand-lg temple-navbar sticky-top" id="main-navbar">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand" href="<?= site_url('/') ?>">
            🕉 Puthiyidathu Kshethram
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMain"
                aria-controls="navbarMain"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/') ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('about') ?>">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('vazhipads') ?>">Vazhipads</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('gallery') ?>">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('monthly-pooja') ?>">Monthly Pooja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('events') ?>">Events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('donate') ?>">Donate</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('contact') ?>">Contact</a>
                </li>
            </ul>

            <!-- Right Side: Auth / User -->
            <div class="d-flex align-items-center gap-3">

                <?php if (session()->get('user_id')): ?>

                    <!-- Notification Bell -->
                    <a href="<?= site_url('notifications') ?>"
                       class="notification-bell text-decoration-none position-relative"
                       aria-label="Notifications">
                        <i class="bi bi-bell fs-5"></i>
                        <span class="notification-badge"
                              id="notif-count-badge"
                              data-logged-in="1"
                              style="display:none;">0</span>
                    </a>

                    <!-- User Dropdown -->
                    <div class="dropdown">
                        <a href="#"
                           class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle"
                           id="userDropdown"
                           data-bs-toggle="dropdown"
                           aria-expanded="false"
                           style="color: rgba(255,255,255,0.85);">
                            <div class="rounded-circle bg-accent d-flex align-items-center justify-content-center"
                                 style="width:34px;height:34px;background:var(--color-accent);color:var(--color-dark);font-weight:700;font-size:0.85rem;">
                                <?= esc(strtoupper(substr(session()->get('user_name') ?? 'U', 0, 1))) ?>
                            </div>
                            <span class="d-none d-lg-inline" style="font-size:0.875rem;font-weight:500;">
                                <?= esc(session()->get('user_name') ?? 'User') ?>
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="<?= site_url('dashboard') ?>">
                                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= site_url('profile') ?>">
                                    <i class="bi bi-person me-2"></i>Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= site_url('my-bookings') ?>">
                                    <i class="bi bi-calendar-check me-2"></i>My Bookings
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= site_url('my-donations') ?>">
                                    <i class="bi bi-heart me-2"></i>My Donations
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= site_url('logout') ?>">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </div>

                <?php else: ?>

                    <!-- Login / Register Buttons -->
                    <a href="<?= site_url('login') ?>"
                       class="btn btn-sm btn-temple-outline">
                        Login
                    </a>
                    <a href="<?= site_url('register') ?>"
                       class="btn btn-sm btn-temple">
                        Register
                    </a>

                <?php endif; ?>

            </div><!-- /.d-flex -->
        </div><!-- /.navbar-collapse -->
    </div><!-- /.container -->
</nav>
