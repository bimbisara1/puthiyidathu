/**
 * Puthiyidathu Maha Ganapathi Kshethram — Temple JS
 * Core UI interactions: loader, navbar, scroll animations, back-to-top
 */

(function ($) {
    'use strict';

    /* ----------------------------------------------------------------
       Page Loader
    ---------------------------------------------------------------- */
    function initPageLoader() {
        var $loader = $('#page-loader');
        if (!$loader.length) return;

        function hideLoader() {
            setTimeout(function () {
                $loader.addClass('hidden');
                setTimeout(function () {
                    $loader.remove();
                }, 500);
            }, 300);
        }

        // If window already loaded (e.g. script runs after load event), hide immediately
        if (document.readyState === 'complete') {
            hideLoader();
        } else {
            $(window).on('load', hideLoader);
        }
    }

    /* ----------------------------------------------------------------
       Sticky Navbar
    ---------------------------------------------------------------- */
    function initStickyNavbar() {
        var $navbar = $('.temple-navbar');
        if (!$navbar.length) return;

        var scrollThreshold = 80;

        function updateNavbar() {
            if ($(window).scrollTop() > scrollThreshold) {
                $navbar.addClass('scrolled');
            } else {
                $navbar.removeClass('scrolled');
            }
        }

        $(window).on('scroll.navbar', updateNavbar);
        updateNavbar(); // run on init
    }

    /* ----------------------------------------------------------------
       Back to Top Button
    ---------------------------------------------------------------- */
    function initBackToTop() {
        var $btn = $('#back-to-top');
        if (!$btn.length) return;

        $(window).on('scroll.backtotop', function () {
            if ($(this).scrollTop() > 300) {
                $btn.addClass('visible');
            } else {
                $btn.removeClass('visible');
            }
        });

        $btn.on('click', function (e) {
            e.preventDefault();
            $('html, body').animate({ scrollTop: 0 }, 600, 'swing');
        });
    }

    /* ----------------------------------------------------------------
       Scroll-triggered Animations (Intersection Observer)
    ---------------------------------------------------------------- */
    function initScrollAnimations() {
        var elements = document.querySelectorAll('.animate-on-scroll');
        if (!elements.length) return;

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animated');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.15,
                rootMargin: '0px 0px -50px 0px'
            });

            elements.forEach(function (el) {
                observer.observe(el);
            });
        } else {
            // Fallback: show all immediately
            elements.forEach(function (el) {
                el.classList.add('animated');
            });
        }
    }

    /* ----------------------------------------------------------------
       Active Nav Link Highlighting
    ---------------------------------------------------------------- */
    function initActiveNavLink() {
        var currentPath = window.location.pathname;
        $('.temple-navbar .nav-link').each(function () {
            var href = $(this).attr('href');
            if (href && currentPath === href) {
                $(this).addClass('active');
            }
        });
    }

    /* ----------------------------------------------------------------
       Notification Bell — Poll unread count every 60s
    ---------------------------------------------------------------- */
    function initNotificationPoll() {
        var $badge = $('.notification-badge');
        if (!$badge.length) return;

        var isLoggedIn = $badge.data('logged-in');
        if (!isLoggedIn) return;

        function fetchCount() {
            $.getJSON(BASE_URL + 'notifications/count', function (data) {
                if (data.count > 0) {
                    $badge.text(data.count).show();
                } else {
                    $badge.hide();
                }
            }).fail(function () {
                // Silently fail — don't disrupt UX
            });
        }

        fetchCount();
        setInterval(fetchCount, 60000);
    }

    /* ----------------------------------------------------------------
       AJAX Cart Badge Update
    ---------------------------------------------------------------- */
    function initCartBadge() {
        $(document).on('cart:updated', function (e, count) {
            var $cartBadge = $('.cart-count-badge');
            if (count > 0) {
                $cartBadge.text(count).show();
            } else {
                $cartBadge.hide();
            }
        });
    }

    /* ----------------------------------------------------------------
       SweetAlert2 Confirm Helpers
    ---------------------------------------------------------------- */
    window.TempleConfirm = {
        /**
         * Show a confirmation dialog before form submission.
         * Usage: <form data-confirm="Are you sure?">
         */
        initForms: function () {
            $(document).on('submit', 'form[data-confirm]', function (e) {
                e.preventDefault();
                var $form = $(this);
                var message = $form.data('confirm') || 'Are you sure?';

                Swal.fire({
                    title: 'Confirm',
                    text: message,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#7B1E1E',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, proceed',
                    cancelButtonText: 'Cancel'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        $form.off('submit').submit();
                    }
                });
            });
        },

        /**
         * Show a confirmation before following a link.
         * Usage: <a href="..." data-confirm="Delete this?">
         */
        initLinks: function () {
            $(document).on('click', 'a[data-confirm]', function (e) {
                e.preventDefault();
                var href = $(this).attr('href');
                var message = $(this).data('confirm') || 'Are you sure?';

                Swal.fire({
                    title: 'Confirm',
                    text: message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#7B1E1E',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, proceed',
                    cancelButtonText: 'Cancel'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        window.location.href = href;
                    }
                });
            });
        }
    };

    /* ----------------------------------------------------------------
       Flash Message Auto-dismiss
    ---------------------------------------------------------------- */
    function initFlashMessages() {
        setTimeout(function () {
            $('.alert-dismissible.auto-dismiss').fadeOut(500, function () {
                $(this).remove();
            });
        }, 5000);
    }

    /* ----------------------------------------------------------------
       Admin Sidebar Toggle (mobile)
    ---------------------------------------------------------------- */
    function initAdminSidebar() {
        $('#sidebar-toggle').on('click', function () {
            $('.admin-sidebar').toggleClass('open');
        });

        // Close sidebar when clicking outside on mobile
        $(document).on('click', function (e) {
            if ($(window).width() < 992) {
                if (!$(e.target).closest('.admin-sidebar, #sidebar-toggle').length) {
                    $('.admin-sidebar').removeClass('open');
                }
            }
        });
    }

    /* ----------------------------------------------------------------
       Tooltip & Popover Init (Bootstrap)
    ---------------------------------------------------------------- */
    function initBootstrapComponents() {
        // Tooltips
        var tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        tooltipEls.forEach(function (el) {
            new bootstrap.Tooltip(el);
        });

        // Popovers
        var popoverEls = document.querySelectorAll('[data-bs-toggle="popover"]');
        popoverEls.forEach(function (el) {
            new bootstrap.Popover(el);
        });
    }

    /* ----------------------------------------------------------------
       Document Ready
    ---------------------------------------------------------------- */
    $(document).ready(function () {
        initPageLoader();
        initStickyNavbar();
        initBackToTop();
        initScrollAnimations();
        initActiveNavLink();
        initNotificationPoll();
        initCartBadge();
        initFlashMessages();
        initAdminSidebar();
        initBootstrapComponents();

        if (typeof Swal !== 'undefined') {
            TempleConfirm.initForms();
            TempleConfirm.initLinks();
        }
    });

})(jQuery);
