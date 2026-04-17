<footer class="temple-footer">
    <div class="container">
        <div class="row gy-4">

            <!-- Temple Info -->
            <div class="col-lg-4 col-md-6">
                <h5><?= esc(temple_setting('site_name', 'Puthiyidathu Maha Ganapathi Kshethram')) ?></h5>
                <p class="mb-3" style="font-size:0.9rem;color:rgba(255,255,255,0.65);">
                    <?= esc(temple_setting('site_tagline', 'Devotion · Tradition · Blessings')) ?>
                </p>
                <!-- Social Links -->
                <div class="social-links">
                    <?php $facebook = temple_setting('social_facebook', ''); ?>
                    <?php if ($facebook): ?>
                        <a href="<?= esc($facebook) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    <?php endif; ?>

                    <?php $instagram = temple_setting('social_instagram', ''); ?>
                    <?php if ($instagram): ?>
                        <a href="<?= esc($instagram) ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    <?php endif; ?>

                    <?php $youtube = temple_setting('social_youtube', ''); ?>
                    <?php if ($youtube): ?>
                        <a href="<?= esc($youtube) ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                    <?php endif; ?>

                    <?php $twitter = temple_setting('social_twitter', ''); ?>
                    <?php if ($twitter): ?>
                        <a href="<?= esc($twitter) ?>" target="_blank" rel="noopener noreferrer" aria-label="Twitter / X">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <h5>Quick Links</h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-1"><a href="<?= site_url('/') ?>">Home</a></li>
                    <li class="mb-1"><a href="<?= site_url('about') ?>">About</a></li>
                    <li class="mb-1"><a href="<?= site_url('vazhipads') ?>">Vazhipads</a></li>
                    <li class="mb-1"><a href="<?= site_url('gallery') ?>">Gallery</a></li>
                    <li class="mb-1"><a href="<?= site_url('contact') ?>">Contact</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6 col-6">
                <h5>Contact</h5>
                <ul class="list-unstyled mb-0" style="font-size:0.875rem;color:rgba(255,255,255,0.65);">
                    <?php $address = temple_setting('contact_address', ''); ?>
                    <?php if ($address): ?>
                        <li class="mb-2">
                            <i class="bi bi-geo-alt me-2" style="color:var(--color-accent);"></i>
                            <?= esc($address) ?>
                        </li>
                    <?php endif; ?>

                    <?php $phone = temple_setting('contact_phone', ''); ?>
                    <?php if ($phone): ?>
                        <li class="mb-2">
                            <i class="bi bi-telephone me-2" style="color:var(--color-accent);"></i>
                            <a href="tel:<?= esc($phone) ?>"><?= esc($phone) ?></a>
                        </li>
                    <?php endif; ?>

                    <?php $email = temple_setting('contact_email', ''); ?>
                    <?php if ($email): ?>
                        <li class="mb-2">
                            <i class="bi bi-envelope me-2" style="color:var(--color-accent);"></i>
                            <a href="mailto:<?= esc($email) ?>"><?= esc($email) ?></a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="col-lg-3 col-md-6">
                <h5>Newsletter</h5>
                <p style="font-size:0.875rem;color:rgba(255,255,255,0.65);">
                    Subscribe to receive temple updates and event notifications.
                </p>
                <form id="newsletter-form" class="d-flex gap-2" novalidate>
                    <?= csrf_field() ?>
                    <input type="email"
                           id="newsletter-email"
                           name="email"
                           class="form-control form-control-sm"
                           placeholder="Your email address"
                           required
                           aria-label="Email address for newsletter">
                    <button type="submit"
                            class="btn btn-sm btn-temple text-nowrap"
                            id="newsletter-submit">
                        Subscribe
                    </button>
                </form>
                <div id="newsletter-msg" class="mt-2" style="font-size:0.8rem;" aria-live="polite"></div>
            </div>

        </div><!-- /.row -->

        <!-- Footer Bottom -->
        <div class="footer-bottom text-center">
            <p class="mb-0">
                &copy; <?= date('Y') ?>
                <?= esc(temple_setting('site_name', 'Puthiyidathu Maha Ganapathi Kshethram')) ?>.
                All rights reserved.
            </p>
        </div>

    </div><!-- /.container -->
</footer>

<script>
(function () {
    'use strict';

    var form = document.getElementById('newsletter-form');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var emailInput = document.getElementById('newsletter-email');
        var msgDiv     = document.getElementById('newsletter-msg');
        var submitBtn  = document.getElementById('newsletter-submit');

        if (!emailInput.value.trim()) {
            msgDiv.innerHTML = '<span class="text-warning">Please enter your email address.</span>';
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Subscribing…';

        var formData = new FormData(form);

        fetch('<?= site_url('newsletter') ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (data.success) {
                msgDiv.innerHTML = '<span style="color:#D4AF37;">' + data.message + '</span>';
                form.reset();
            } else {
                msgDiv.innerHTML = '<span class="text-warning">' + (data.message || 'Something went wrong.') + '</span>';
            }
        })
        .catch(function () {
            msgDiv.innerHTML = '<span class="text-warning">Unable to subscribe. Please try again.</span>';
        })
        .finally(function () {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Subscribe';
        });
    });
})();
</script>
