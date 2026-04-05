<?= $this->extend('layout/frontend') ?>
<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero text-center text-white" style="background: linear-gradient(135deg, #FFB346, #A23F5C); padding: 150px 0;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1 class="display-3 fw-bold mb-4">Membangun Website yang Bekerja untuk Bisnis Anda</h1>
                <p class="lead fs-4 mb-5">Kami membantu brand berkembang melalui solusi digital yang cepat, scalable, dan dirancang dengan strategi yang tepat.</p>
                <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
                    <a href="<?= base_url('contact') ?>" class="btn btn-lg px-5 py-3 fw-medium" style="background: linear-gradient(45deg, #FFB346, #A23F5C); border: none; color: white; font-size: 1.1rem;">
                        Mulai Proyek
                    </a>
                    <a href="<?= base_url('portfolio') ?>" class="btn btn-lg px-5 py-3 fw-medium btn-outline-light">Lihat Portofolio</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Preview -->
<section class="py-5" style="background: rgba(255,255,255,0.95);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title mb-4">Partner Digital untuk Pertumbuhan <?= esc($profile['company_name'] ?? 'US Creative') ?></h2>
                <p class="lead"><?= substr(esc($profile['description'] ?? ''), 0, 200) ?>...</p>
                <a href="<?= base_url('about') ?>" class="btn btn-primary mt-3">Tentang Kami</a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="<?= base_url('uploads/profile/' . ($profile['logo'] ?? 'favicon.ico')) ?>" alt="<?= esc($profile['company_name'] ?? 'US Creative') ?> Logo" class="img-fluid rounded shadow" style="max-height: 300px;">
            </div>
        </div>
    </div>
</section>

<!-- Services Preview -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title display-4">Layanan Kami</h2>
        </div>
        <div class="row g-4">
            <?php foreach (array_slice($services ?? [], 0, 6) as $service): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card h-100 p-4 border border-teal rounded-4" style="border-color: #135851; transition: all 0.3s;">
                        <div class="service-icon mb-4">
                            <i class="<?= esc($service['icon'] ?? 'fas fa-cogs') ?> fa-2x"></i>
                        </div>
                        <h4><?= esc($service['service_name']) ?></h4>
                        <p><?= substr(esc($service['description'] ?? ''), 0, 100) ?>...</p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?= base_url('services') ?>" class="btn btn-primary btn-lg" style="background: #FFB346; border-color: #FFB346;">Lihat Semua Layanan</a>
        </div>
    </div>
</section>

<!-- Portfolio Preview -->
<section class="py-5" style="background: rgba(255,255,255,0.95);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title display-4">Hasil Kerja Kami</h2>
        </div>
        <div class="row g-4">
            <?php foreach (array_slice($gallery ?? [], 0, 6) as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="portfolio-card h-100 overflow-hidden rounded-4 shadow-lg">
                        <img src="<?= base_url('uploads/gallery/' . $item['image']) ?>" class="card-img-top" alt="<?= esc($item['title']) ?>" style="height: 250px; object-fit: cover; width: 100%;">
                        <div class="card-body text-center p-4">
                            <h5 class="card-title"><?= esc($item['title']) ?></h5>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?= base_url('portfolio') ?>" class="btn btn-primary btn-lg" style="background: #FFB346; border-color: #FFB346;">Lihat Portofolio Lengkap</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 text-white" style="background: var(--navy);">
    <div class="container text-center">
        <h2 class="display-4 mb-4">Siap Memulai Proyek Digital Anda?</h2>
        <p class="lead mb-5"><?= esc($profile['company_name'] ?? 'US Creative') ?> siap membantu transformasi digital bisnis Anda</p>
        <a href="<?= base_url('contact') ?>" class="btn btn-lg px-5 py-3 fw-semibold" style="background: #FFB346; border-color: #FFB346; color: #102329; font-size: 1.1rem;">
            <i class="fas fa-arrow-right me-2"></i>Hubungi Sekarang
        </a>
    </div>
</section>

<?= $this->endSection() ?>