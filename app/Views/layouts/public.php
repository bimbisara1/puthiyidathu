<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($pageTitle ?? temple_setting('meta_title', 'Puthiyidathu Maha Ganapathi Kshethram')) ?></title>
    <meta name="description" content="<?= esc($metaDescription ?? temple_setting('meta_description', 'Puthiyidathu Maha Ganapathi Kshethram — Book vazhipads, donate, and stay connected with the temple.')) ?>">

    <!-- Open Graph -->
    <meta property="og:title" content="<?= esc($pageTitle ?? temple_setting('meta_title', 'Puthiyidathu Maha Ganapathi Kshethram')) ?>">
    <meta property="og:description" content="<?= esc($metaDescription ?? temple_setting('meta_description', 'Puthiyidathu Maha Ganapathi Kshethram')) ?>">
    <meta property="og:image" content="<?= esc($ogImage ?? base_url('assets/images/og-image.jpg')) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= esc(current_url()) ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600;700&family=Noto+Sans+Malayalam:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Swiper -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/swiper/swiper-bundle.min.css') ?>">

    <!-- GLightbox -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/glightbox/css/glightbox.min.css') ?>">

    <!-- DataTables -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/datatables/css/dataTables.bootstrap5.min.css') ?>">

    <!-- Temple CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/temple.css') ?>">

    <!-- Page-specific CSS -->
    <?= $extraCss ?? '' ?>
</head>
<body>

    <!-- Page Loader -->
    <div id="page-loader">
        <div class="loader-spinner"></div>
    </div>

    <?= $this->include('partials/loader') ?>

    <?= $this->include('partials/navbar') ?>

    <main id="main-content">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('partials/footer') ?>

    <!-- Back to Top -->
    <a href="#" id="back-to-top" class="back-to-top-btn" aria-label="Back to top">
        <i class="bi bi-arrow-up"></i>
    </a>

    <!-- jQuery 3.7 -->
    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>

    <!-- Bootstrap 5.3 JS -->
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

    <!-- Swiper JS -->
    <script src="<?= base_url('assets/vendor/swiper/swiper-bundle.min.js') ?>"></script>

    <!-- GLightbox JS -->
    <script src="<?= base_url('assets/vendor/glightbox/js/glightbox.min.js') ?>"></script>

    <!-- SweetAlert2 -->
    <script src="<?= base_url('assets/vendor/sweetalert2/sweetalert2.all.min.js') ?>"></script>

    <!-- Temple JS -->
    <script>
        var BASE_URL = '<?= site_url('/') ?>';
    </script>
    <script src="<?= base_url('assets/js/temple.js') ?>"></script>

    <!-- Page-specific JS -->
    <?= $extraJs ?? '' ?>

</body>
</html>
