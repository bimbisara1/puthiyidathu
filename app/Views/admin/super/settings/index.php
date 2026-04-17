<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-gear me-2"></i>Site Settings</h4>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form action="<?= site_url('admin/settings') ?>" method="post">
    <?= csrf_field() ?>

    <!-- Nav tabs -->
    <ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#general">General</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#contact">Contact</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#social">Social</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#seo">SEO</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#notifications">Notifications</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#payment">Payment</a></li>
    </ul>

    <div class="tab-content">

        <!-- General -->
        <div class="tab-pane fade show active" id="general">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3"><h6 class="mb-0">General Settings</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Site Name</label>
                            <input type="text" name="site_name" class="form-control" value="<?= esc($settings['site_name'] ?? 'Puthiyidathu Maha Ganapathi Kshethram') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Site Tagline</label>
                            <input type="text" name="site_tagline" class="form-control" value="<?= esc($settings['site_tagline'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Temple Name (Malayalam)</label>
                            <input type="text" name="temple_name_ml" class="form-control" value="<?= esc($settings['temple_name_ml'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Established Year</label>
                            <input type="text" name="established_year" class="form-control" value="<?= esc($settings['established_year'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">About Text</label>
                            <textarea name="about_text" class="form-control" rows="4"><?= esc($settings['about_text'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact -->
        <div class="tab-pane fade" id="contact">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3"><h6 class="mb-0">Contact Settings</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="contact_phone" class="form-control" value="<?= esc($settings['contact_phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="contact_email" class="form-control" value="<?= esc($settings['contact_email'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="contact_address" class="form-control" rows="3"><?= esc($settings['contact_address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Google Maps Embed URL</label>
                            <input type="text" name="maps_embed_url" class="form-control" value="<?= esc($settings['maps_embed_url'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">WhatsApp Number</label>
                            <input type="text" name="whatsapp_number" class="form-control" value="<?= esc($settings['whatsapp_number'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social -->
        <div class="tab-pane fade" id="social">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3"><h6 class="mb-0">Social Media</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label"><i class="bi bi-facebook me-1"></i>Facebook URL</label>
                            <input type="url" name="social_facebook" class="form-control" value="<?= esc($settings['social_facebook'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="bi bi-instagram me-1"></i>Instagram URL</label>
                            <input type="url" name="social_instagram" class="form-control" value="<?= esc($settings['social_instagram'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="bi bi-youtube me-1"></i>YouTube URL</label>
                            <input type="url" name="social_youtube" class="form-control" value="<?= esc($settings['social_youtube'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="bi bi-twitter-x me-1"></i>Twitter/X URL</label>
                            <input type="url" name="social_twitter" class="form-control" value="<?= esc($settings['social_twitter'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEO -->
        <div class="tab-pane fade" id="seo">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3"><h6 class="mb-0">SEO Settings</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" value="<?= esc($settings['meta_title'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="3"><?= esc($settings['meta_description'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control" value="<?= esc($settings['meta_keywords'] ?? '') ?>" placeholder="keyword1, keyword2, ...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Google Analytics ID</label>
                            <input type="text" name="google_analytics_id" class="form-control" value="<?= esc($settings['google_analytics_id'] ?? '') ?>" placeholder="G-XXXXXXXXXX">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="tab-pane fade" id="notifications">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3"><h6 class="mb-0">Notification Settings</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">SMTP Host</label>
                            <input type="text" name="smtp_host" class="form-control" value="<?= esc($settings['smtp_host'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">SMTP Port</label>
                            <input type="number" name="smtp_port" class="form-control" value="<?= esc($settings['smtp_port'] ?? '587') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">SMTP Encryption</label>
                            <select name="smtp_encryption" class="form-select">
                                <option value="tls" <?= ($settings['smtp_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' ?>>TLS</option>
                                <option value="ssl" <?= ($settings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SMTP Username</label>
                            <input type="text" name="smtp_username" class="form-control" value="<?= esc($settings['smtp_username'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SMTP Password</label>
                            <input type="password" name="smtp_password" class="form-control" placeholder="Leave blank to keep current">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">From Email</label>
                            <input type="email" name="mail_from_email" class="form-control" value="<?= esc($settings['mail_from_email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">From Name</label>
                            <input type="text" name="mail_from_name" class="form-control" value="<?= esc($settings['mail_from_name'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment -->
        <div class="tab-pane fade" id="payment">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3"><h6 class="mb-0">Payment Settings</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Payment Gateway</label>
                            <select name="payment_gateway" class="form-select">
                                <option value="razorpay" <?= ($settings['payment_gateway'] ?? '') === 'razorpay' ? 'selected' : '' ?>>Razorpay</option>
                                <option value="payu" <?= ($settings['payment_gateway'] ?? '') === 'payu' ? 'selected' : '' ?>>PayU</option>
                                <option value="ccavenue" <?= ($settings['payment_gateway'] ?? '') === 'ccavenue' ? 'selected' : '' ?>>CCAvenue</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gateway Mode</label>
                            <select name="payment_mode" class="form-select">
                                <option value="test" <?= ($settings['payment_mode'] ?? 'test') === 'test' ? 'selected' : '' ?>>Test / Sandbox</option>
                                <option value="live" <?= ($settings['payment_mode'] ?? '') === 'live' ? 'selected' : '' ?>>Live</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">API Key / Merchant ID</label>
                            <input type="text" name="payment_api_key" class="form-control" value="<?= esc($settings['payment_api_key'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">API Secret</label>
                            <input type="password" name="payment_api_secret" class="form-control" placeholder="Leave blank to keep current">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Currency</label>
                            <input type="text" name="payment_currency" class="form-control" value="<?= esc($settings['payment_currency'] ?? 'INR') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /.tab-content -->

    <div class="mt-4">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="bi bi-check-lg me-1"></i>Save All Settings
        </button>
    </div>
</form>

<?= $this->endSection() ?>
