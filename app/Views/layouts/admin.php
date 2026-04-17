<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($pageTitle ?? 'Admin Panel') ?> — <?= esc(temple_setting('site_name', 'Puthiyidathu Kshethram')) ?></title>

    <!-- Bootstrap 5.3 -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/datatables/css/dataTables.bootstrap5.min.css') ?>">

    <!-- Temple CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/temple.css') ?>">

    <!-- Page-specific CSS -->
    <?= $extraCss ?? '' ?>
</head>
<body class="admin-layout">

    <?= $this->include('partials/admin_sidebar') ?>

    <div class="admin-content">

        <?= $this->include('partials/admin_topbar') ?>

        <div class="admin-content-inner p-4">
            <?= $this->renderSection('content') ?>
        </div>

    </div>

    <!-- jQuery 3.7 -->
    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>

    <!-- Bootstrap 5.3 JS -->
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

    <!-- DataTables JS -->
    <script src="<?= base_url('assets/vendor/datatables/js/dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/datatables/js/dataTables.bootstrap5.min.js') ?>"></script>

    <!-- Chart.js 4 -->
    <script src="<?= base_url('assets/vendor/chartjs/chart.umd.min.js') ?>"></script>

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
