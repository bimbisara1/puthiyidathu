<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header py-4 bg-light border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="h3 mb-1 fw-bold text-temple">Your Booking Cart</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('vazhipads') ?>">Vazhipads</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Cart</li>
                    </ol>
                </nav>
            </div>
            <?php if (! empty($cart)): ?>
            <div class="col-auto">
                <span class="badge bg-temple fs-6"><?= count($cart) ?> item<?= count($cart) !== 1 ? 's' : '' ?></span>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Flash Messages -->
<?= $this->include('partials/alerts') ?>

<section class="py-5">
    <div class="container">

        <?php if (empty($cart)): ?>
        <!-- Empty Cart State -->
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="bi bi-cart-x display-1 text-muted"></i>
            </div>
            <h2 class="h4 mb-3">Your cart is empty</h2>
            <p class="text-muted mb-4">Browse our vazhipads and add them to your cart to make a booking.</p>
            <a href="<?= site_url('vazhipads') ?>" class="btn btn-temple btn-lg">
                <i class="bi bi-grid me-2"></i>Browse Vazhipads
            </a>
        </div>

        <?php else: ?>
        <div class="row g-4">
            <!-- Cart Items -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="cart-table">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Vazhipad</th>
                                        <th style="min-width:150px;">Date</th>
                                        <th style="min-width:100px;">Qty</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($cart as $cartKey => $item): ?>
                                <tr class="cart-item-row" data-cart-key="<?= esc($cartKey) ?>">
                                    <td class="ps-4">
                                        <div class="fw-semibold"><?= esc($item['vazhipad_name']) ?></div>
                                        <?php if (! empty($item['timing'])): ?>
                                        <small class="text-muted"><i class="bi bi-clock me-1"></i><?= esc($item['timing']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <input type="date"
                                               class="form-control form-control-sm cart-date"
                                               data-cart-key="<?= esc($cartKey) ?>"
                                               value="<?= esc($item['booking_date']) ?>"
                                               min="<?= date('Y-m-d') ?>">
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm" style="max-width:110px;">
                                            <button class="btn btn-outline-secondary btn-qty-minus" type="button"
                                                    data-cart-key="<?= esc($cartKey) ?>">−</button>
                                            <input type="number"
                                                   class="form-control text-center cart-qty"
                                                   data-cart-key="<?= esc($cartKey) ?>"
                                                   value="<?= (int) $item['quantity'] ?>"
                                                   min="1" max="99">
                                            <button class="btn btn-outline-secondary btn-qty-plus" type="button"
                                                    data-cart-key="<?= esc($cartKey) ?>">+</button>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <span class="item-line-total fw-semibold">
                                            <?= format_price($item['price'] * $item['quantity']) ?>
                                        </span>
                                        <div class="small text-muted"><?= format_price($item['price']) ?> each</div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger btn-remove-item"
                                                data-cart-key="<?= esc($cartKey) ?>"
                                                title="Remove item">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Pooja Offerings Sub-section -->
                                <tr class="offerings-row bg-light" data-cart-key="<?= esc($cartKey) ?>">
                                    <td colspan="5" class="px-4 py-3">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <h6 class="mb-0 text-temple">
                                                <i class="bi bi-people me-2"></i>Pooja Offerings
                                                <small class="text-muted fw-normal">(Add beneficiaries for this vazhipad)</small>
                                            </h6>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-temple btn-add-offering"
                                                    data-cart-key="<?= esc($cartKey) ?>">
                                                <i class="bi bi-person-plus me-1"></i>Add Person
                                            </button>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0 offerings-table"
                                                   id="offerings-<?= esc($cartKey) ?>">
                                                <thead class="table-secondary">
                                                    <tr>
                                                        <th>Beneficiary Name</th>
                                                        <th>Janma Nakshatra</th>
                                                        <th>Offering Date</th>
                                                        <th class="text-center" style="width:60px;">Remove</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="offerings-tbody">
                                                <?php foreach ($item['offerings'] as $offeringIdx => $offering): ?>
                                                <tr class="offering-row"
                                                    data-cart-key="<?= esc($cartKey) ?>"
                                                    data-offering-index="<?= $offeringIdx ?>">
                                                    <td>
                                                        <input type="text"
                                                               class="form-control form-control-sm offering-beneficiary"
                                                               value="<?= esc($offering['beneficiary_name']) ?>"
                                                               placeholder="Beneficiary Name" required>
                                                    </td>
                                                    <td>
                                                        <select class="form-select form-select-sm offering-nakshatra"
                                                                style="font-family: 'Noto Sans Malayalam', sans-serif;" required>
                                                            <option value="">-- Select Nakshatra --</option>
                                                            <?php foreach ($nakshatras as $n): ?>
                                                            <option value="<?= esc($n['ml']) ?>"
                                                                    data-en="<?= esc($n['en']) ?>"
                                                                    <?= ($n['ml'] === $offering['janma_nakshatra']) ? 'selected' : '' ?>>
                                                                <?= esc($n['ml']) ?> (<?= esc($n['en']) ?>)
                                                            </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <input type="hidden" class="offering-nakshatra-en"
                                                               value="<?= esc($offering['nakshatra_en']) ?>">
                                                    </td>
                                                    <td>
                                                        <input type="date"
                                                               class="form-control form-control-sm offering-date"
                                                               value="<?= esc($offering['offering_date']) ?>"
                                                               min="<?= date('Y-m-d') ?>" required>
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button"
                                                                class="btn btn-sm btn-outline-danger btn-remove-offering"
                                                                data-cart-key="<?= esc($cartKey) ?>"
                                                                data-offering-index="<?= $offeringIdx ?>"
                                                                title="Remove offering">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                                <?php if (empty($item['offerings'])): ?>
                                                <tr class="no-offerings-row">
                                                    <td colspan="4" class="text-center text-muted small py-2">
                                                        No offerings added yet. Click "Add Person" to add beneficiaries.
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="<?= site_url('vazhipads') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Continue Browsing
                    </a>
                </div>
            </div>

            <!-- Cart Summary -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 sticky-top" style="top:80px;">
                    <div class="card-header bg-temple text-white">
                        <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $grandTotal = 0.0;
                        foreach ($cart as $item) {
                            $grandTotal += $item['price'] * $item['quantity'];
                        }
                        ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Items (<?= count($cart) ?>)</span>
                            <span id="cart-subtotal"><?= format_price($grandTotal) ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                            <span>Total</span>
                            <span id="cart-total" class="text-temple"><?= format_price($grandTotal) ?></span>
                        </div>
                        <a href="<?= site_url('booking/checkout') ?>" class="btn btn-temple btn-lg w-100">
                            <i class="bi bi-check2-circle me-2"></i>Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>

<!-- Cart AJAX (inline — jQuery and SweetAlert2 loaded by layout) -->
<script>
(function ($) {
    'use strict';

    var CSRF_TOKEN_NAME = '<?= csrf_token() ?>';
    var CSRF_HASH      = '<?= csrf_hash() ?>';

    function csrfData() {
        var d = {};
        d[CSRF_TOKEN_NAME] = CSRF_HASH;
        return d;
    }

    function updateCsrf(response) {
        if (response && response.csrf_hash) {
            CSRF_HASH = response.csrf_hash;
        }
    }

    // ---- Remove cart item ----
    $(document).on('click', '.btn-remove-item', function () {
        var cartKey = $(this).data('cart-key');
        Swal.fire({
            title: 'Remove item?',
            text: 'This vazhipad will be removed from your cart.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, remove',
            confirmButtonColor: '#8B4513',
        }).then(function (result) {
            if (result.isConfirmed) {
                $.post(BASE_URL + 'booking/cart/remove', $.extend({ cart_key: cartKey }, csrfData()), function (res) {
                    updateCsrf(res);
                    if (res.success) {
                        $('[data-cart-key="' + cartKey + '"]').remove();
                        if (res.cart_count === 0) {
                            location.reload();
                        }
                    }
                }, 'json');
            }
        });
    });

    // ---- Quantity buttons ----
    $(document).on('click', '.btn-qty-minus', function () {
        var cartKey = $(this).data('cart-key');
        var $input  = $('.cart-qty[data-cart-key="' + cartKey + '"]');
        var val     = Math.max(1, parseInt($input.val()) - 1);
        $input.val(val).trigger('change');
    });

    $(document).on('click', '.btn-qty-plus', function () {
        var cartKey = $(this).data('cart-key');
        var $input  = $('.cart-qty[data-cart-key="' + cartKey + '"]');
        var val     = Math.min(99, parseInt($input.val()) + 1);
        $input.val(val).trigger('change');
    });

    // ---- Update cart (qty or date change) ----
    function updateCartItem(cartKey) {
        var qty  = $('.cart-qty[data-cart-key="' + cartKey + '"]').val();
        var date = $('.cart-date[data-cart-key="' + cartKey + '"]').val();

        $.post(BASE_URL + 'booking/cart/update', $.extend({
            cart_key:     cartKey,
            quantity:     qty,
            booking_date: date
        }, csrfData()), function (res) {
            updateCsrf(res);
            if (res.success) {
                $('#cart-total, #cart-subtotal').text(res.total);
            }
        }, 'json');
    }

    $(document).on('change', '.cart-qty', function () {
        updateCartItem($(this).data('cart-key'));
    });

    $(document).on('change', '.cart-date', function () {
        updateCartItem($(this).data('cart-key'));
    });

    // ---- Add offering ----
    $(document).on('click', '.btn-add-offering', function () {
        var cartKey = $(this).data('cart-key');
        var date    = $('.cart-date[data-cart-key="' + cartKey + '"]').val() || '';

        $.post(BASE_URL + 'booking/cart/offering/add', $.extend({
            cart_key:         cartKey,
            beneficiary_name: '',
            janma_nakshatra:  '',
            nakshatra_en:     '',
            offering_date:    date
        }, csrfData()), function (res) {
            updateCsrf(res);
            if (res.success) {
                var $tbody = $('#offerings-' + cartKey + ' .offerings-tbody');
                $tbody.find('.no-offerings-row').remove();
                $tbody.append(res.html);
            }
        }, 'json');
    });

    // ---- Remove offering ----
    $(document).on('click', '.btn-remove-offering', function () {
        var cartKey       = $(this).data('cart-key');
        var offeringIndex = $(this).data('offering-index');
        var $row          = $(this).closest('tr.offering-row');

        $.post(BASE_URL + 'booking/cart/offering/remove', $.extend({
            cart_key:       cartKey,
            offering_index: offeringIndex
        }, csrfData()), function (res) {
            updateCsrf(res);
            if (res.success) {
                $row.remove();
                // Re-index remaining rows
                $('#offerings-' + cartKey + ' .offering-row').each(function (i) {
                    $(this).attr('data-offering-index', i);
                    $(this).find('.btn-remove-offering').attr('data-offering-index', i);
                });
                if ($('#offerings-' + cartKey + ' .offering-row').length === 0) {
                    $('#offerings-' + cartKey + ' .offerings-tbody').append(
                        '<tr class="no-offerings-row"><td colspan="4" class="text-center text-muted small py-2">No offerings added yet. Click "Add Person" to add beneficiaries.</td></tr>'
                    );
                }
            }
        }, 'json');
    });

    // ---- Sync nakshatra hidden field ----
    $(document).on('change', '.offering-nakshatra', function () {
        var en = $(this).find(':selected').data('en') || '';
        $(this).closest('tr').find('.offering-nakshatra-en').val(en);
    });

}(jQuery));
</script>

<?= $this->endSection() ?>
