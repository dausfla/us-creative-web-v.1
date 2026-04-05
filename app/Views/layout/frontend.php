<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' | ' : '' ?><?= $profile['company_name'] ?? 'US Creative' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --navy: #102329;
            --navy-dark: #0a161a;
            --orange: #FFB346;
            --pink: #A23F5C;
            --teal: #135851;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }

        /* Animated Gradient Background */
        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .gradient-bg {
            background: linear-gradient(-45deg, var(--navy), var(--teal), var(--pink), var(--orange), var(--navy));
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }

        /* Navbar */
        .navbar {
            background: rgba(16, 35, 41, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            padding: 1rem 0;
        }

        .navbar.scrolled {
            background: rgba(16, 35, 41, 0.98) !important;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.2);
            padding: 0.5rem 0;
        }

        .navbar-brand img {
            height: 45px;
            transition: all 0.3s ease;
        }

        .navbar-brand span {
            font-weight: 700;
            font-size: 1.5rem;
            margin-left: 0.5rem;
        }

        .nav-link {
            color: white !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: var(--orange) !important;
            transform: translateY(-2px);
        }

        .btn-signin {
            background: linear-gradient(45deg, var(--orange), var(--pink));
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            color: white;
            box-shadow: 0 4px 15px rgba(255, 179, 70, 0.4);
            transition: all 0.3s ease;
        }

        .btn-signin:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 179, 70, 0.6);
            color: white !important;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 179, 70, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Cards */
        .service-card,
        .portfolio-card {
            transition: all 0.4s ease;
            border: none;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .service-card:hover,
        .portfolio-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(19, 88, 81, 0.3);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--orange), var(--pink));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            margin: 0 auto 1.5rem;
            box-shadow: 0 10px 30px rgba(255, 179, 70, 0.4);
            transition: all 0.3s ease;
        }

        .service-card:hover .service-icon {
            transform: rotate(10deg) scale(1.1);
        }

        /* Section padding */
        section {
            padding: clamp(60px, 10vw, 120px) 0;
        }

        .section-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 700;
            position: relative;
            margin-bottom: 3rem;
            color: var(--navy);
        }

        .section-title::after {
            content: '';
            width: 80px;
            height: 5px;
            background: linear-gradient(90deg, var(--orange), var(--pink));
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 3px;
        }

        /* Footer */
        footer {
            background: var(--navy-dark);
            color: white;
            padding: clamp(40px, 8vw, 80px) 0 40px;
        }

        footer h5,
        footer h6 {
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--orange);
        }

        footer a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        footer a:hover {
            color: var(--orange);
            padding-left: 0.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand span {
                font-size: 1.3rem;
            }

            section {
                padding: 60px 0;
            }
        }
    </style>
</head>

<body class="gradient-bg position-relative">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?= base_url('/') ?>">
                <img src="<?= base_url($profile['logo'] ?? '/favicon.ico') ?>" alt="<?= $profile['company_name'] ?? 'US Creative' ?>" class="me-2">
                <span><?= $profile['company_name'] ?? 'US Creative' ?></span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('about') ?>">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('services') ?>">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('contact') ?>">Contact</a></li>
                    <li class="nav-item ms-3">
                        <a href="<?= base_url('admin') ?>" class="btn btn-signin">
                            <i class="fas fa-sign-in-alt me-1"></i>Sign In
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="margin-top: 80px;">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5><?= $profile['company_name'] ?? 'US Creative' ?></h5>
                    <p><?= $profile['description'] ?? '' ?></p>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="<?= base_url('/') ?>"><i class="fas fa-chevron-right me-2"></i>Home</a></li>
                        <li><a href="<?= base_url('about') ?>"><i class="fas fa-chevron-right me-2"></i>About Us</a></li>
                        <li><a href="<?= base_url('services') ?>"><i class="fas fa-chevron-right me-2"></i>Services</a></li>
                        <li><a href="<?= base_url('portfolio') ?>"><i class="fas fa-chevron-right me-2"></i>Portfolio</a></li>
                        <li><a href="<?= base_url('contact') ?>"><i class="fas fa-chevron-right me-2"></i>Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12 mb-4">
                    <h6>Contact Info</h6>
                    <p><i class="fas fa-map-marker-alt me-2"></i><?= $profile['address'] ?? 'Kota Bogor, Jawa Barat, Indonesia' ?></p>
                    <p><i class="fas fa-phone me-2"></i><a href="tel:<?= $profile['phone'] ?? '' ?>"><?= $profile['phone'] ?? '085924518195' ?></a></p>
                    <p><i class="fas fa-envelope me-2"></i><a href="mailto:<?= $profile['email'] ?? '' ?>"><?= $profile['email'] ?? 'firdausmila664@gmail.com' ?></a></p>
                </div>
            </div>
            <hr class="my-4 opacity-25">
            <div class="text-center">
                <p class="mb-0">&copy; 2026 <?= $profile['company_name'] ?? 'US Creative' ?>. Built with Passion. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // AOS Init
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Navbar Scroll Effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Service Card Hover
        document.querySelectorAll('.service-card, .portfolio-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.border = '1px solid rgba(19, 88, 81, 0.5)';
            });
            card.addEventListener('mouseleave', () => {
                card.style.border = 'none';
            });
        });
    </script>
</body>

</html>