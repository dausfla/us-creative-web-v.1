<?= $this->extend('layout/frontend') ?>
<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero text-center text-white py-5" data-aos="fade-down" style="background: linear-gradient(-45deg, #102329, #135851, #A23F5C, #FFB346); background-size: 400% 400%; animation: gradientBG 12s ease infinite;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1 class="display-3 fw-bold mb-4">Layanan Profesional Kami</h1>
                <p class="lead fs-4 mb-5">Temukan solusi digital lengkap untuk membawa bisnis Anda ke level berikutnya dengan tim <?= esc($profile['company_name'] ?? 'US Creative') ?></p>
                <a href="<?= base_url('contact') ?>" class="btn btn-lg px-5 py-3 fw-semibold" style="background: linear-gradient(45deg, #FFB346, #A23F5C); border: none; color: white; font-size: 1.2rem; box-shadow: 0 10px 30px rgba(255, 179, 70, 0.4);">
                    <i class="fas fa-rocket me-2"></i>Mulai Proyek
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="py-5" style="background: rgba(255,255,255,0.95);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title display-4 mb-4">Solusi Digital Lengkap</h2>
            <p class="text-muted lead">Layanan premium yang telah membantu puluhan bisnis di Bogor dan seluruh Indonesia</p>
        </div>

        <div class="row g-4">
            <?php foreach ($services ?? [] as $index => $service): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($index * 100) ?>">
                    <div class="service-card h-100 p-5 text-center rounded-4 position-relative overflow-hidden glass-effect">
                        <div class="service-icon mb-4 position-relative z-index-10">
                            <i class="<?= esc($service['icon'] ?? 'fas fa-cogs') ?> fa-2x" style="color: white;"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-3 text-dark"><?= esc($service['service_name']) ?></h3>
                        <p class="text-muted mb-4"><?= esc($service['description']) ?></p>
                        <a href="<?= base_url('contact') ?>" class="btn btn-konsultasi position-relative z-index-10">
                            <i class="fab fa-whatsapp me-2"></i>Konsultasikan Sekarang
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (empty($services)): ?>
                <div class="col-12 text-center py-5">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle fa-2x mb-3 d-block"></i>
                        <h4>Tidak ada layanan ditemukan</h4>
                        <p>Kelola layanan Anda melalui <a href="<?= base_url('admin/services') ?>">Admin Panel</a></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 text-white text-center" data-aos="zoom-in" style="background: linear-gradient(135deg, var(--navy), var(--teal));">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="display-4 fw-bold mb-4">Siap Mengubah Bisnis Anda?</h2>
                <p class="lead mb-5">Hubungi <?= esc($profile['company_name'] ?? 'US Creative') ?> sekarang dan dapatkan konsultasi gratis untuk proyek digital Anda</p>
                <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
                    <a href="https://wa.me/<?= str_replace(['+', ' ', '-'], '', $profile['phone'] ?? '085924518195') ?>?text=Halo%20US%20Creative,%20saya%20ingin%20konsultasi%20tentang%20website" class="btn btn-lg px-5 py-3 fw-semibold" style="background: #25D366; border: none; color: white; font-size: 1.1rem;">
                        <i class="fab fa-whatsapp me-2"></i>WhatsApp Sekarang
                    </a>
                    <a href="<?= base_url('contact') ?>" class="btn btn-lg px-5 py-3 fw-semibold btn-outline-light">Detail Kontak</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .glass-effect {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .glass-effect:hover {
        transform: translateY(-12px) scale(1.02);
        background: rgba(255, 255, 255, 0.25);
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 179, 70, 0.3);
    }

    .btn-konsultasi {
        background: linear-gradient(45deg, #FFB346, #A23F5C);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-konsultasi:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(255, 179, 70, 0.4);
        color: white !important;
    }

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
</style>

<?= $this->endSection() ?>