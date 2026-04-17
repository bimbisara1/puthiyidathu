<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header py-4" style="background: linear-gradient(135deg, #7B1E1E 0%, #C96A2B 100%);">
    <div class="container">
        <h1 class="text-white mb-1" style="font-family: 'Cinzel', serif;">My Profile</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-warning">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>" class="text-warning">Dashboard</a></li>
                <li class="breadcrumb-item active text-white-50">Profile</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <?= $this->include('partials/alerts') ?>

                <!-- Profile Photo & Basic Info -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-person-circle me-2" style="color:#7B1E1E;"></i>
                            Profile Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="<?= site_url('profile') ?>" method="post"
                              enctype="multipart/form-data" novalidate>
                            <?= csrf_field() ?>

                            <!-- Profile Photo -->
                            <div class="text-center mb-4">
                                <?php
                                $photoPath = $user['profile_photo'] ?? '';
                                if ($photoPath && file_exists(WRITEPATH . 'uploads/' . $photoPath)) {
                                    $photoSrc = base_url('uploads/' . esc($photoPath));
                                } else {
                                    $photoSrc = base_url('assets/images/placeholders/avatar.png');
                                }
                                ?>
                                <img src="<?= $photoSrc ?>"
                                     alt="Profile Photo"
                                     class="rounded-circle mb-3 border"
                                     style="width:100px;height:100px;object-fit:cover;">
                                <div>
                                    <label for="profile_photo" class="form-label fw-medium d-block">
                                        Update Profile Photo
                                    </label>
                                    <input type="file"
                                           id="profile_photo"
                                           name="profile_photo"
                                           class="form-control"
                                           accept="image/jpeg,image/png,image/webp,image/gif"
                                           style="max-width:320px;margin:0 auto;">
                                    <div class="form-text">JPEG, PNG, WebP or GIF — max 5 MB</div>
                                </div>
                            </div>

                            <hr>

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       class="form-control"
                                       value="<?= esc(old('name', $user['name'] ?? '')) ?>"
                                       required
                                       maxlength="150">
                            </div>

                            <!-- Phone -->
                            <div class="mb-4">
                                <label for="phone" class="form-label fw-medium">Phone Number</label>
                                <input type="tel"
                                       id="phone"
                                       name="phone"
                                       class="form-control"
                                       value="<?= esc(old('phone', $user['phone'] ?? '')) ?>"
                                       maxlength="20"
                                       placeholder="+91 XXXXX XXXXX">
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn text-white px-4"
                                        style="background:linear-gradient(135deg,#7B1E1E,#C96A2B);">
                                    <i class="bi bi-check-lg me-1"></i> Save Changes
                                </button>
                                <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Email Change Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-envelope me-2" style="color:#7B1E1E;"></i>
                            Change Email Address
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info d-flex align-items-start gap-2 mb-4" role="alert">
                            <i class="bi bi-info-circle-fill flex-shrink-0 mt-1"></i>
                            <div>
                                <strong>Email change requires re-verification.</strong><br>
                                After submitting a new email address, a verification link will be sent to the
                                new address. Your email will not change until you click that link.
                            </div>
                        </div>

                        <p class="text-muted small mb-3">
                            Current email: <strong><?= esc($user['email'] ?? '') ?></strong>
                        </p>

                        <form action="<?= site_url('profile/email') ?>" method="post" novalidate>
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="new_email" class="form-label fw-medium">
                                    New Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email"
                                       id="new_email"
                                       name="new_email"
                                       class="form-control"
                                       value="<?= esc(old('new_email')) ?>"
                                       required
                                       maxlength="191"
                                       placeholder="new@example.com">
                            </div>

                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-envelope-check me-1"></i> Request Email Change
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
