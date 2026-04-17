<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($pageTitle ?? 'Login') ?> — <?= esc(temple_setting('site_name', 'Puthiyidathu Maha Ganapathi Kshethram')) ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #7B1E1E, #C96A2B);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .auth-header .temple-name {
            font-family: 'Cinzel', serif;
            color: #D4AF37;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
            text-decoration: none;
            display: block;
        }

        .auth-header .temple-name:hover {
            color: #f0cc5a;
        }

        .auth-header .temple-tagline {
            color: rgba(255, 255, 255, 0.75);
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        .auth-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.25);
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 440px;
        }

        .auth-card .form-control:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }

        .auth-card .btn-auth {
            background: linear-gradient(90deg, #D4AF37 0%, #C96A2B 100%);
            color: #3E2723;
            border: none;
            font-weight: 600;
            padding: 0.75rem;
            border-radius: 6px;
            width: 100%;
            font-family: 'Poppins', sans-serif;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .auth-card .btn-auth:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            color: #3E2723;
        }

        .auth-footer-links {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .auth-footer-links a {
            color: #D4AF37;
            text-decoration: none;
            font-weight: 500;
        }

        .auth-footer-links a:hover {
            color: #f0cc5a;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- Temple Logo / Name Header -->
    <div class="auth-header">
        <a href="<?= site_url('/') ?>" class="temple-name">
            🕉 <?= esc(temple_setting('site_name', 'Puthiyidathu Maha Ganapathi Kshethram')) ?>
        </a>
        <p class="temple-tagline"><?= esc(temple_setting('site_tagline', 'Devotion · Tradition · Blessings')) ?></p>
    </div>

    <!-- Auth Content Card -->
    <div class="auth-card">
        <?= $this->renderSection('content') ?>
    </div>

    <!-- Bootstrap 5.3 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
