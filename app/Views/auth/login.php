<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Admin <?= $profile['company_name'] ?? 'US Creative' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --navy: #102329;
            --orange: #FFB346;
            --pink: #A23F5C;
            --teal: #135851;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(-45deg, var(--navy), var(--teal), var(--pink), var(--orange));
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        @keyframes gradientBG {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(25px);
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 420px;
            width: 90%;
        }

        .login-header {
            background: rgba(255, 255, 255, 0.1);
            padding: 2.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .login-logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--orange), var(--pink));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
            box-shadow: 0 15px 35px rgba(255, 179, 70, 0.4);
        }

        .login-title {
            color: white;
            font-weight: 700;
            font-size: clamp(1.5rem, 4vw, 2rem);
            margin-bottom: 0.25rem;
        }

        .login-subtitle {
            color: rgba(255, 255, 255, 0.85);
            font-size: 1rem;
        }

        .login-body {
            padding: 2.5rem;
        }

        .alert-danger {
            border: none;
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-floating {
            margin-bottom: 1.25rem;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
            height: 58px;
            font-size: 1rem;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .form-control:focus {
            background: white;
            border-color: var(--orange);
            box-shadow: 0 0 0 0.3rem rgba(255, 179, 70, 0.25);
            transform: translateY(-2px);
        }

        .form-floating>label {
            color: #666;
            padding-left: 1.25rem;
            font-weight: 500;
        }

        .btn-login {
            background: linear-gradient(45deg, var(--orange), var(--pink));
            border: none;
            border-radius: 12px;
            padding: 1.1rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            width: 100%;
            box-shadow: 0 12px 35px rgba(255, 179, 70, 0.4);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 58px;
        }

        .btn-login:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 45px rgba(255, 179, 70, 0.6);
            color: white !important;
        }

        .demo-info {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .demo-info small {
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
        }

        @media (max-width: 480px) {
            .login-card {
                margin: 1rem;
            }

            .login-body {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h1 class="login-title"><?= $profile['company_name'] ?? 'US Creative' ?> Admin</h1>
            <p class="login-subtitle">Masuk ke Panel Kontrol</p>
        </div>

        <div class="login-body">
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i><?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/login') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="form-floating">
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" value="<?= old('username') ?>" required autofocus>
                    <label for="username">
                        <i class="fas fa-user-circle me-1"></i>Username
                    </label>
                </div>

                <div class="form-floating">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    <label for="password">
                        <i class="fas fa-lock me-1"></i>Password
                    </label>
                </div>

                <button type="submit" class="btn btn-login mb-4">
                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                </button>
            </form>

            <div class="demo-info">
                <small>Demo: <strong>admin</strong> / <strong>admin123</strong></small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>