<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<?= $this->include('partials/alerts') ?>

<!-- Page Header -->
<section class="page-header py-5 text-white"
         style="background: linear-gradient(135deg, #7B1E1E, #C96A2B);">
    <div class="container text-center">
        <h1 class="fw-bold mb-2" style="font-family: 'Cinzel', serif;" data-animate="fade-up">
            Contact Us
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item">
                    <a href="<?= site_url('/') ?>" class="text-warning text-decoration-none">Home</a>
                </li>
                <li class="breadcrumb-item active text-white" aria-current="page">Contact</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section py-5">
    <div class="container">
        <div class="row g-5">

            <!-- Contact Form -->
            <div class="col-lg-7" data-animate="fade-up">
                <div class="card border-0 shadow-sm p-4 p-md-5">
                    <h3 class="fw-bold mb-1" style="color: #7B1E1E; font-family: 'Cinzel', serif;">
                        Send Us a Message
                    </h3>
                    <p class="text-muted mb-4">
                        We'd love to hear from you. Fill in the form below and we'll get back to you as soon as possible.
                    </p>

                    <!-- Contact Form (AJAX) -->
                    <form id="contactForm" novalidate>
                        <?= csrf_field() ?>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label for="contact_name" class="form-label fw-semibold">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       id="contact_name"
                                       name="name"
                                       class="form-control"
                                       placeholder="Your full name"
                                       required
                                       maxlength="150"
                                       value="<?= esc(old('name')) ?>">
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="col-sm-6">
                                <label for="contact_email" class="form-label fw-semibold">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email"
                                       id="contact_email"
                                       name="email"
                                       class="form-control"
                                       placeholder="your@email.com"
                                       required
                                       maxlength="191"
                                       value="<?= esc(old('email')) ?>">
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                            <div class="col-sm-6">
                                <label for="contact_phone" class="form-label fw-semibold">
                                    Phone Number
                                </label>
                                <input type="tel"
                                       id="contact_phone"
                                       name="phone"
                                       class="form-control"
                                       placeholder="+91 XXXXX XXXXX"
                                       maxlength="20"
                                       value="<?= esc(old('phone')) ?>">
                            </div>
                            <div class="col-sm-6">
                                <label for="contact_subject" class="form-label fw-semibold">
                                    Subject
                                </label>
                                <input type="text"
                                       id="contact_subject"
                                       name="subject"
                                       class="form-control"
                                       placeholder="How can we help?"
                                       maxlength="255"
                                       value="<?= esc(old('subject')) ?>">
                            </div>
                            <div class="col-12">
                                <label for="contact_message" class="form-label fw-semibold">
                                    Message <span class="text-danger">*</span>
                                </label>
                                <textarea id="contact_message"
                                          name="message"
                                          class="form-control"
                                          rows="6"
                                          placeholder="Write your message here…"
                                          required
                                          minlength="10"><?= esc(old('message')) ?></textarea>
                                <div class="invalid-feedback">Please enter a message (at least 10 characters).</div>
                            </div>
                            <div class="col-12">
                                <button type="submit" id="contactSubmitBtn" class="btn btn-danger btn-lg w-100">
                                    <span class="btn-text">
                                        <i class="bi bi-send me-2"></i>Send Message
                                    </span>
                                    <span class="btn-loading d-none">
                                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                        Sending…
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Form response message -->
                    <div id="contactFormResponse" class="mt-3 d-none"></div>
                </div>
            </div>

            <!-- Contact Info & Map -->
            <div class="col-lg-5" data-animate="fade-up">

                <!-- Info Cards -->
                <div class="mb-4">
                    <?php $address = temple_setting('temple_address', ''); ?>
                    <?php if (! empty($address)): ?>
                    <div class="d-flex mb-4">
                        <div class="contact-icon-wrap me-3 flex-shrink-0">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:48px;height:48px;background:linear-gradient(135deg,#7B1E1E,#C96A2B);">
                                <i class="bi bi-geo-alt-fill text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #7B1E1E;">Address</h6>
                            <p class="text-muted mb-0 small"><?= nl2br(esc($address)) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php $phone = temple_setting('temple_phone', ''); ?>
                    <?php if (! empty($phone)): ?>
                    <div class="d-flex mb-4">
                        <div class="contact-icon-wrap me-3 flex-shrink-0">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:48px;height:48px;background:linear-gradient(135deg,#7B1E1E,#C96A2B);">
                                <i class="bi bi-telephone-fill text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #7B1E1E;">Phone</h6>
                            <a href="tel:<?= esc($phone) ?>" class="text-muted text-decoration-none small">
                                <?= esc($phone) ?>
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php $email = temple_setting('temple_email', ''); ?>
                    <?php if (! empty($email)): ?>
                    <div class="d-flex mb-4">
                        <div class="contact-icon-wrap me-3 flex-shrink-0">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:48px;height:48px;background:linear-gradient(135deg,#7B1E1E,#C96A2B);">
                                <i class="bi bi-envelope-fill text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #7B1E1E;">Email</h6>
                            <a href="mailto:<?= esc($email) ?>" class="text-muted text-decoration-none small">
                                <?= esc($email) ?>
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Google Maps Embed -->
                <?php $mapsEmbed = temple_setting('google_maps_embed', ''); ?>
                <?php if (! empty($mapsEmbed)): ?>
                <div class="ratio ratio-4x3 rounded-3 overflow-hidden shadow-sm">
                    <?= $mapsEmbed ?>
                </div>
                <?php else: ?>
                <div class="ratio ratio-4x3 rounded-3 overflow-hidden shadow-sm bg-light d-flex align-items-center justify-content-center">
                    <div class="text-center text-muted p-4">
                        <i class="bi bi-map fs-1 mb-2 d-block"></i>
                        <p class="mb-0 small">Map will be displayed here once configured.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<!-- Contact form AJAX (inline — jQuery loaded by layout) -->
<script>
$(document).ready(function () {
    var $form     = $('#contactForm');
    var $btn      = $('#contactSubmitBtn');
    var $response = $('#contactFormResponse');

    $form.on('submit', function (e) {
        e.preventDefault();

        // Basic HTML5 validation
        if (!this.checkValidity()) {
            e.stopPropagation();
            $form.addClass('was-validated');
            return;
        }

        // Show loading state
        $btn.find('.btn-text').addClass('d-none');
        $btn.find('.btn-loading').removeClass('d-none');
        $btn.prop('disabled', true);
        $response.addClass('d-none').html('');

        var formData = $form.serialize();

        $.ajax({
            url: '<?= site_url('contact') ?>',
            method: 'POST',
            data: formData,
            success: function (data, status, xhr) {
                // CI4 redirects on success — if we get HTML back, treat as success
                $response
                    .removeClass('d-none alert-danger')
                    .addClass('alert alert-success')
                    .html('<i class="bi bi-check-circle-fill me-2"></i>Your message has been sent successfully! We will get back to you soon.');
                $form[0].reset();
                $form.removeClass('was-validated');
            },
            error: function (xhr) {
                var msg = 'Something went wrong. Please try again.';
                try {
                    var json = JSON.parse(xhr.responseText);
                    if (json.message) msg = json.message;
                } catch (ex) {}
                $response
                    .removeClass('d-none alert-success')
                    .addClass('alert alert-danger')
                    .html('<i class="bi bi-exclamation-triangle-fill me-2"></i>' + msg);
            },
            complete: function () {
                $btn.find('.btn-text').removeClass('d-none');
                $btn.find('.btn-loading').addClass('d-none');
                $btn.prop('disabled', false);
            }
        });
    });
});
</script>

<?= $this->endSection() ?>
