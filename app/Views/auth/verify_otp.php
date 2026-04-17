<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP — Puthiyidathu Maha Ganapathi Kshethram</title>

    <!-- Bootstrap 5 CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- Google Fonts: Cinzel + Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --temple-primary:  #7B1E1E;
            --temple-accent:   #D4AF37;
            --temple-dark:     #3E2723;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--temple-primary) 0%, #C96A2B 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
        }

        .auth-card-header {
            background: var(--temple-primary);
            padding: 2rem 2rem 1.5rem;
            text-align: center;
        }

        .auth-card-header h1 {
            font-family: 'Cinzel', serif;
            color: var(--temple-accent);
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.04em;
        }

        .auth-card-header p {
            color: rgba(255, 255, 255, 0.75);
            font-size: 0.85rem;
            margin: 0.4rem 0 0;
        }

        .auth-card-body {
            padding: 2rem;
        }

        .form-label {
            font-weight: 500;
            color: var(--temple-dark);
            font-size: 0.9rem;
        }

        .form-control:focus {
            border-color: var(--temple-accent);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }

        .otp-input {
            font-size: 1.5rem;
            letter-spacing: 0.5rem;
            text-align: center;
        }

        .btn-temple {
            background: linear-gradient(135deg, var(--temple-primary), #C96A2B);
            color: #fff;
            border: none;
            font-weight: 600;
            letter-spacing: 0.03em;
            padding: 0.65rem 1.5rem;
            border-radius: 0.5rem;
            transition: opacity 0.2s;
        }

        .btn-temple:hover {
            opacity: 0.9;
            color: #fff;
        }

        .auth-links a {
            color: var(--temple-primary);
            text-decoration: none;
            font-size: 0.875rem;
        }

        .auth-links a:hover {
            color: var(--temple-accent);
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="auth-card">
    <!-- Card Header -->
    <div class="auth-card-header">
        <h1>Verify OTP</h1>
        <p>Enter the 6-digit code sent to your email</p>
    </div>

    <!-- Card Body -->
    <div class="auth-card-body">

        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0 ps-3">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <p class="text-muted small mb-4">
            A 6-digit verification code has been sent to your registered email address. The code expires in 10 minutes.
        </p>

        <!-- OTP Form -->
        <form action="<?= site_url('/verify-otp') ?>" method="post" novalidate>
            <?= csrf_field() ?>

            <div class="mb-4">
                <label for="otp_code" class="form-label">OTP Code</label>
                <input
                    type="text"
                    id="otp_code"
                    name="otp_code"
                    class="form-control otp-input"
                    maxlength="6"
                    placeholder="000000"
                    required
                    autocomplete="one-time-code"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                >
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-temple">Verify Account</button>
            </div>
        </form>

        <hr>

        <div class="auth-links text-center mt-3">
            <a href="<?= site_url('/register') ?>">← Back to Register</a>
        </div>

    </div><!-- /.auth-card-body -->
</div><!-- /.auth-card -->

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
