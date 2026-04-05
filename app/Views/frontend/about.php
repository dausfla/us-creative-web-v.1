<?= $this->extend('layout/frontend') ?>
<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero text-center text-white py-5">
    <div class="container">
        <h1 class="display-4">Tentang <?= esc($profile['company_name'] ?? 'US Creative') ?></h1>
        <p class="lead"><?= esc($profile['description'] ?? 'Digital agency yang fokus pada pengembangan website dan solusi digital') ?></p>
    </div>
</section>

<!-- Vision Mission -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h2 class="section-title mb-4">Visi</h2>
                <p class="lead"><?= $profile['vision'] ?? 'Menjadi partner digital terpercaya dalam membantu bisnis berkembang di era digital.' ?></p>
            </div>
            <div class="col-lg-6">
                <h2 class="section-title mb-4">Misi</h2>
                <p><?= nl2br(esc($profile['mission'] ?? 'Memberikan solusi digital yang relevan dan berdampak; Mengedepankan kualitas, performa, dan pengalaman pengguna; Membangun hubungan jangka panjang dengan klien.')) ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Value Proposition -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title display-4">Mengapa Memilih <?= esc($profile['company_name'] ?? 'US Creative') ?></h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="service-icon mb-4 mx-auto">
                    <i class="fas fa-lightbulb fa-2x"></i>
                </div>
                <h4>Strategic Approach</h4>
                <p>Kami tidak hanya membangun website, tapi merancang strategi digital yang tepat untuk bisnis Anda.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="service-icon mb-4 mx-auto">
                    <i class="fas fa-rocket fa-2x"></i>
                </div>
                <h4>Modern Tech</h4>
                <p>Menggunakan teknologi terkini seperti CodeIgniter 4, Bootstrap 5, dan best practices terkini.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="service-icon mb-4 mx-auto">
                    <i class="fas fa-chart-line fa-2x"></i>
                </div>
                <h4>Scalable Solution</h4>
                <p>Semua solusi dirancang untuk scale sesuai pertumbuhan bisnis Anda.</p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>