<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header py-4 bg-light border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="h3 mb-1 fw-bold text-temple">Make a Donation</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Donate</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Flash Messages -->
<?= $this->include('partials/alerts') ?>

<section class="py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">

            <!-- Donation Form -->
            <div class="col-lg-7">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-temple text-white">
                        <h5 class="mb-0"><i class="bi bi-heart-fill me-2"></i>Donation Details</h5>
                    </div>
                    <div class="card-body p-4">

                        <div id="donation-alert" class="d-none mb-3"></div>

                        <form id="donation-form" novalidate>
                            <?= csrf_field() ?>

                            <!-- Amount -->
                            <div class="mb-4">
                                <label for="amount" class="form-label fw-semibold">
                                    Donation Amount (₹) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-currency-rupee"></i></span>
                                    <input type="number"
                                           class="form-control form-control-lg"
                                           id="amount"
                                           name="amount"
                                           min="1"
                                           step="1"
                                           placeholder="Enter amount"
                                           required>
                                </div>
                                <!-- Quick-select preset amounts -->
                                <div class="mt-2 d-flex flex-wrap gap-2">
                                    <?php foreach ([101, 251, 501, 1001, 5001] as $preset): ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-temple btn-preset-amount"
                                            data-amount="<?= $preset ?>">
                                        ₹<?= number_format($preset) ?>
                                    </button>
                                    <?php endforeach; ?>
                                </div>
                                <div class="invalid-feedback" id="amount-error"></div>
                            </div>

                            <!-- Purpose -->
                            <div class="mb-3">
                                <label for="purpose" class="form-label fw-semibold">Purpose</label>
                                <select class="form-select" id="purpose" name="purpose">
                                    <option value="">-- Select Purpose (Optional) --</option>
                                    <option value="Temple Renovation">Temple Renovation</option>
                                    <option value="Festival Celebration">Festival Celebration</option>
                                    <option value="Daily Pooja">Daily Pooja</option>
                                    <option value="Annadanam">Annadanam</option>
                                    <option value="General Donation">General Donation</option>
                                </select>
                            </div>

                            <!-- Donor Name -->
                            <div class="mb-3">
                                <label for="donor_name" class="form-label fw-semibold">
                                    Your Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control"
                                       id="donor_name"
                                       name="donor_name"
                                       maxlength="150"
                                       placeholder="Full name"
                                       required>
                                <div class="invalid-feedback" id="donor_name-error"></div>
                            </div>

                            <!-- Donor Email -->
                            <div class="mb-3">
                                <label for="donor_email" class="form-label fw-semibold">Email Address</label>
                                <input type="email"
                                       class="form-control"
                                       id="donor_email"
                                       name="donor_email"
                                       maxlength="191"
                                       placeholder="you@example.com">
                                <div class="invalid-feedback" id="donor_email-error"></div>
                            </div>

                            <!-- Donor Phone -->
                            <div class="mb-4">
                                <label for="donor_phone" class="form-label fw-semibold">Phone Number</label>
                                <input type="tel"
                                       class="form-control"
                                       id="donor_phone"
                                       name="donor_phone"
                                       maxlength="20"
                                       placeholder="+91 XXXXX XXXXX">
                            </div>

                            <!-- Submit -->
                            <div class="d-grid">
                                <button type="button" class="btn btn-temple btn-lg" id="btn-donate">
                                    <i class="bi bi-heart-fill me-2"></i>Donate Now
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            <!-- Info Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 bg-light mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-temple mb-3">
                            <i class="bi bi-info-circle me-2"></i>Why Donate?
                        </h6>
                        <p class="small text-muted mb-2">
                            Your generous contribution helps us maintain the temple, conduct daily rituals,
                            and serve the community through Annadanam and festivals.
                        </p>
                        <p class="small text-muted mb-0">
                            Every donation, big or small, is a blessing to the deity and the devotees.
                        </p>
                    </div>
                </div>

                <div class="card border-0 bg-light">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-temple mb-3">
                            <i class="bi bi-shield-check me-2"></i>Secure &amp; Trusted
                        </h6>
                        <ul class="list-unstyled small text-muted mb-0">
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Secure payment processing</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Instant confirmation</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Donation receipt via email</li>
                            <li><i class="bi bi-check2 text-success me-2"></i>Tax exemption eligible</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
(function ($) {
    'use strict';

    // Preset amount buttons
    $(document).on('click', '.btn-preset-amount', function () {
        $('#amount').val($(this).data('amount'));
        $('.btn-preset-amount').removeClass('active btn-temple').addClass('btn-outline-temple');
        $(this).removeClass('btn-outline-temple').addClass('active btn-temple');
    });

    // Donate button — SweetAlert2 confirmation then AJAX submit
    $('#btn-donate').on('click', function () {
        var amount    = $.trim($('#amount').val());
        var donorName = $.trim($('#donor_name').val());

        // Basic client-side check before showing confirmation
        if (! amount || parseFloat(amount) < 1) {
            $('#amount').addClass('is-invalid');
            $('#amount-error').text('Please enter a valid donation amount (minimum ₹1).');
            return;
        }
        if (! donorName) {
            $('#donor_name').addClass('is-invalid');
            $('#donor_name-error').text('Please enter your name.');
            return;
        }

        Swal.fire({
            title: 'Confirm Donation?',
            html: 'You are about to donate <strong>₹' + parseFloat(amount).toLocaleString('en-IN') + '</strong>.<br>Thank you for your generosity!',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-heart-fill me-1"></i> Yes, Donate',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#8B4513',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
        }).then(function (result) {
            if (result.isConfirmed) {
                submitDonation();
            }
        });
    });

    function submitDonation() {
        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        $('#donation-alert').addClass('d-none').removeClass('alert-success alert-danger').html('');

        var $btn = $('#btn-donate');
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Processing...');

        $.ajax({
            url: BASE_URL + 'donate',
            method: 'POST',
            data: $('#donation-form').serialize(),
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    Swal.fire({
                        title: 'Thank You!',
                        text: res.message,
                        icon: 'success',
                        confirmButtonColor: '#8B4513',
                        confirmButtonText: 'View Confirmation',
                    }).then(function () {
                        window.location.href = BASE_URL + 'donate/success/' + res.reference;
                    });
                } else {
                    // Show field-level validation errors
                    if (res.errors) {
                        $.each(res.errors, function (field, msg) {
                            $('#' + field).addClass('is-invalid');
                            $('#' + field + '-error').text(msg);
                        });
                    }
                    var errMsg = res.message || 'Please correct the errors above and try again.';
                    $('#donation-alert')
                        .removeClass('d-none alert-success')
                        .addClass('alert alert-danger')
                        .html('<i class="bi bi-exclamation-triangle me-2"></i>' + errMsg);
                }
            },
            error: function () {
                $('#donation-alert')
                    .removeClass('d-none alert-success')
                    .addClass('alert alert-danger')
                    .html('<i class="bi bi-exclamation-triangle me-2"></i>An unexpected error occurred. Please try again.');
            },
            complete: function () {
                $btn.prop('disabled', false).html('<i class="bi bi-heart-fill me-2"></i>Donate Now');
            },
        });
    }

    // Remove is-invalid on input
    $('#donation-form').on('input change', 'input, select', function () {
        $(this).removeClass('is-invalid');
    });

}(jQuery));
</script>

<?= $this->endSection() ?>
