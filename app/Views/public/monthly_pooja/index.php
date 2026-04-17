<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header py-4" style="background: linear-gradient(135deg, #7B1E1E 0%, #C96A2B 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="text-white mb-1" style="font-family: 'Cinzel', serif;">Monthly Pooja Plans</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-warning">Home</a></li>
                        <li class="breadcrumb-item active text-white-50">Monthly Pooja</li>
                    </ol>
                </nav>
            </div>
            <div class="col-auto">
                <a href="<?= site_url('monthly-pooja/calendar') ?>" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-calendar3 me-1"></i>My Schedule
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Flash Messages -->
<?= $this->include('partials/alerts') ?>

<section class="py-5">
    <div class="container">

        <?php if (empty($plans)): ?>
        <!-- Empty State -->
        <div class="text-center py-5">
            <i class="bi bi-calendar-x display-1 text-muted d-block mb-3"></i>
            <h3 class="h4 mb-2">No Plans Available</h3>
            <p class="text-muted">Monthly pooja plans will be listed here once they are added by the temple administration.</p>
            <a href="<?= site_url('/') ?>" class="btn btn-temple mt-2">
                <i class="bi bi-house me-2"></i>Back to Home
            </a>
        </div>

        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($plans as $plan): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <!-- Plan Header -->
                    <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #7B1E1E 0%, #C96A2B 100%);">
                        <h5 class="mb-1 fw-bold" style="font-family: 'Cinzel', serif;">
                            <?= esc($plan['name']) ?>
                        </h5>
                        <div class="small opacity-75">
                            <i class="bi bi-calendar-week me-1"></i><?= esc($plan['schedule']) ?>
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <!-- Price -->
                        <div class="mb-3">
                            <span class="fs-4 fw-bold text-temple"><?= format_price((float) $plan['price']) ?></span>
                            <span class="text-muted small"> / month</span>
                        </div>

                        <!-- Description -->
                        <?php if (! empty($plan['description'])): ?>
                        <p class="text-muted small flex-grow-1"><?= esc($plan['description']) ?></p>
                        <?php else: ?>
                        <p class="text-muted small flex-grow-1 fst-italic">No description available.</p>
                        <?php endif; ?>

                        <!-- Subscribe Button -->
                        <div class="mt-3">
                            <button type="button"
                                    class="btn btn-temple w-100 btn-subscribe-toggle"
                                    data-plan-id="<?= (int) $plan['id'] ?>"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#subscribe-form-<?= (int) $plan['id'] ?>"
                                    aria-expanded="false"
                                    aria-controls="subscribe-form-<?= (int) $plan['id'] ?>">
                                <i class="bi bi-calendar-plus me-2"></i>Subscribe
                            </button>
                        </div>
                    </div>

                    <!-- Collapsible Subscribe Form -->
                    <div class="collapse" id="subscribe-form-<?= (int) $plan['id'] ?>">
                        <div class="card-footer bg-light border-top p-4">
                            <h6 class="fw-semibold mb-3 text-temple">
                                <i class="bi bi-person-plus me-2"></i>Subscription Details
                            </h6>

                            <form action="<?= site_url('monthly-pooja/subscribe') ?>" method="post"
                                  class="monthly-pooja-form" novalidate>
                                <?= csrf_field() ?>
                                <input type="hidden" name="pooja_id" value="<?= (int) $plan['id'] ?>">

                                <!-- Primary Beneficiary -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">
                                        Beneficiary Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           class="form-control form-control-sm"
                                           name="beneficiary_name"
                                           maxlength="150"
                                           placeholder="Full name of the devotee"
                                           required>
                                </div>

                                <!-- Janma Nakshatra -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">
                                        Janma Nakshatra <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select form-select-sm nakshatra-select"
                                            name="janma_nakshatra"
                                            style="font-family: 'Noto Sans Malayalam', sans-serif;"
                                            required>
                                        <option value="">-- Select Nakshatra --</option>
                                        <?php foreach ($nakshatras as $n): ?>
                                        <option value="<?= esc($n['ml']) ?>" data-en="<?= esc($n['en']) ?>">
                                            <?= esc($n['ml']) ?> (<?= esc($n['en']) ?>)
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <input type="hidden" name="nakshatra_en" class="nakshatra-en-hidden">
                                </div>

                                <!-- Offering Date -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">
                                        Offering Date <span class="text-danger">*</span>
                                    </label>
                                    <input type="date"
                                           class="form-control form-control-sm"
                                           name="offering_date"
                                           min="<?= date('Y-m-d') ?>"
                                           required>
                                </div>

                                <!-- Family Members Section -->
                                <div class="mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <label class="form-label fw-semibold small mb-0">
                                            <i class="bi bi-people me-1"></i>Family Members
                                        </label>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-temple btn-add-family-member"
                                                data-plan-id="<?= (int) $plan['id'] ?>">
                                            <i class="bi bi-person-plus me-1"></i>Add Family Member
                                        </button>
                                    </div>

                                    <!-- Family member rows container -->
                                    <div class="family-members-container" id="family-members-<?= (int) $plan['id'] ?>">
                                        <!-- Rows added dynamically -->
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-temple btn-sm">
                                        <i class="bi bi-check2-circle me-2"></i>Confirm Subscription
                                    </button>
                                    <button type="button"
                                            class="btn btn-outline-secondary btn-sm"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#subscribe-form-<?= (int) $plan['id'] ?>">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</section>

<!-- Family member row template (hidden) -->
<template id="family-member-row-template">
    <div class="family-member-row border rounded p-3 mb-2 bg-white position-relative">
        <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-1 btn-remove-family"
                title="Remove">
            <i class="bi bi-x-lg"></i>
        </button>
        <div class="row g-2">
            <div class="col-12">
                <label class="form-label small fw-semibold">Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-sm"
                       name="family_beneficiary_name[]"
                       placeholder="Family member name" required>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Janma Nakshatra <span class="text-danger">*</span></label>
                <select class="form-select form-select-sm family-nakshatra-select"
                        name="family_janma_nakshatra[]"
                        style="font-family: 'Noto Sans Malayalam', sans-serif;" required>
                    <option value="">-- Select Nakshatra --</option>
                    <?php foreach ($nakshatras as $n): ?>
                    <option value="<?= esc($n['ml']) ?>" data-en="<?= esc($n['en']) ?>">
                        <?= esc($n['ml']) ?> (<?= esc($n['en']) ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
                <input type="hidden" name="family_nakshatra_en[]" class="family-nakshatra-en-hidden">
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Offering Date <span class="text-danger">*</span></label>
                <input type="date" class="form-control form-control-sm"
                       name="family_offering_date[]"
                       min="<?= date('Y-m-d') ?>" required>
            </div>
        </div>
    </div>
</template>

<script>
(function ($) {
    'use strict';

    // Sync nakshatra English hidden field for primary beneficiary
    $(document).on('change', '.nakshatra-select', function () {
        var en = $(this).find(':selected').data('en') || '';
        $(this).closest('form').find('.nakshatra-en-hidden').val(en);
    });

    // Sync nakshatra English hidden field for family members
    $(document).on('change', '.family-nakshatra-select', function () {
        var en = $(this).find(':selected').data('en') || '';
        $(this).closest('.family-member-row').find('.family-nakshatra-en-hidden').val(en);
    });

    // Add family member row
    $(document).on('click', '.btn-add-family-member', function () {
        var planId    = $(this).data('plan-id');
        var $container = $('#family-members-' + planId);
        var template  = document.getElementById('family-member-row-template');
        var clone     = document.importNode(template.content, true);

        // Pre-fill offering date from primary date field
        var primaryDate = $(this).closest('form').find('input[name="offering_date"]').val();
        if (primaryDate) {
            $(clone).find('input[name="family_offering_date[]"]').val(primaryDate);
        }

        $container.append(clone);
    });

    // Remove family member row
    $(document).on('click', '.btn-remove-family', function () {
        $(this).closest('.family-member-row').remove();
    });

    // Form validation before submit
    $(document).on('submit', '.monthly-pooja-form', function (e) {
        var $form = $(this);
        var valid = true;

        $form.find('[required]').each(function () {
            if (! $.trim($(this).val())) {
                $(this).addClass('is-invalid');
                valid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (! valid) {
            e.preventDefault();
            $form.find('.is-invalid').first().focus();
        }
    });

    // Remove is-invalid on input
    $(document).on('input change', '.monthly-pooja-form [required]', function () {
        $(this).removeClass('is-invalid');
    });

}(jQuery));
</script>

<?= $this->endSection() ?>
