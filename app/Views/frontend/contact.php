<?= $this->extend('layout/frontend') ?>
<?= $this->section('content') ?>

<!-- Success Message -->
<?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
    <div class="alert alert-success alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 350px;" role="alert">
        <i class="fas fa-check-circle me-2"></i>Pesan Anda berhasil dikirim ke <?= esc($profile['company_name'] ?? 'US Creative') ?>!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Hero Section -->
<section class="hero text-center text-white py-5" data-aos="fade-down">
    <div class="container">
        <h1 class="display-4 fw-bold">Hubungi <?= esc($profile['company_name'] ?? 'US Creative') ?></h1>
        <p class="lead">Konsultasi gratis untuk proyek website dan solusi digital Anda</p>
    </div>
</section>

<!-- Contact Info -->
<section class="py-5" data-aos="fade-up">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 text-center">
                <div class="service-icon mb-4 mx-auto">
                    <i class="fas fa-map-marker-alt fa-3x" style="color: #135851;"></i>
                </div>
                <h4 class="h3 fw-bold mb-3">Lokasi</h4>
                <p class="lead"><?= esc($profile['address'] ?? 'Kota Bogor, Jawa Barat, Indonesia') ?></p>
            </div>
            <div class="col-lg-4 text-center">
                <div class="service-icon mb-4 mx-auto">
                    <i class="fas fa-phone fa-3x" style="color: #FFB346;"></i>
                </div>
                <h4 class="h3 fw-bold mb-3">Telepon</h4>
                <p class="lead fs-5"><a href="tel:<?= esc($profile['phone'] ?? '085924518195') ?>" class="text-decoration-none"><?= esc($profile['phone'] ?? '085924518195') ?></a></p>
            </div>
            <div class="col-lg-4 text-center">
                <div class="service-icon mb-4 mx-auto">
                    <i class="fas fa-envelope fa-3x" style="color: #A23F5C;"></i>
                </div>
                <h4 class="h3 fw-bold mb-3">Email</h4>
                <p class="lead fs-5"><a href="mailto:<?= esc($profile['email'] ?? 'firdausmila664@gmail.com') ?>" class="text-decoration-none"><?= esc($profile['email'] ?? 'firdausmila664@gmail.com') ?></a></p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section class="py-5" data-aos="fade-up" data-aos-delay="100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-xl border-0 rounded-5 overflow-hidden glass-effect">
                    <div class="card-body p-5 p-lg-5">
                        <div class="text-center mb-5">
                            <h2 class="section-title h1 fw-bold mb-3">Kirim Pesan Langsung</h2>
                            <p class="lead text-muted">Tim kami akan merespon dalam 24 jam</p>
                        </div>

                        <form action="https://formsubmit.co/firdausmila664@gmail.com" method="POST">
                            <input type="hidden" name="_template" value="table">
                            <input type="hidden" name="_next" value="<?= base_url('contact?status=success') ?>">
                            <input type="hidden" name="_captcha" value="false">
                            <input type="hidden" name="_subject" value="Pesan Baru dari <?= esc($profile['company_name'] ?? 'US Creative') ?> Website">

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control form-control-lg" id="name" name="name" placeholder="Nama Lengkap" required>
                                        <label for="name"><i class="fas fa-user me-2"></i>Nama Lengkap</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control form-control-lg" id="email" name="_replyto" placeholder="Email Anda" required>
                                        <label for="email"><i class="fas fa-envelope me-2"></i>Email</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control form-control-lg" id="subject" name="subject" placeholder="Subjek Pesan" required>
                                        <label for="subject"><i class="fas fa-tag me-2"></i>Subjek</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control form-control-lg" id="message" name="message" rows="7" placeholder="Ceritakan tentang proyek Anda..." style="height: 160px;" required></textarea>
                                        <label for="message"><i class="fas fa-edit me-2"></i>Pesan Anda</label>
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary btn-lg px-6 py-3 fw-bold rounded-pill" style="background: linear-gradient(45deg, #FFB346, #A23F5C); border: none; font-size: 1.1rem; box-shadow: 0 10px 30px rgba(255, 179, 70, 0.4); min-width: 220px;">
                                        <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>