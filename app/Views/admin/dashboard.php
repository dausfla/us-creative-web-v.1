<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<!-- Welcome Jumbotron -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Dashboard</h1>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="jumbotron bg-gradient-primary text-white p-4 rounded">
                    <h2 class="display-4">Welcome back, Admin!</h2>
                    <p class="lead">Manage US Creative agency profile here.</p>
                </div>
            </div>
        </div>

        <!-- Small Boxes -->
        <div class="row">
            <!-- Services Box -->
            <div class="col-lg-4 col-6">
                <div class="small-box" style="background-color: #FFB346; color: white;">
                    <div class="inner">
                        <h3><?= esc($total_services ?? 0) ?></h3>
                        <p>Total Services</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <a href="<?= base_url('admin/services') ?>" class="small-box-footer">
                        More info <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Gallery Box -->
            <div class="col-lg-4 col-6">
                <div class="small-box" style="background-color: #135851; color: white;">
                    <div class="inner">
                        <h3><?= esc($total_gallery ?? 0) ?></h3>
                        <p>Total Gallery</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-images"></i>
                    </div>
                    <a href="<?= base_url('admin/gallery') ?>" class="small-box-footer">
                        More info <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Users Box -->
            <div class="col-lg-4 col-6">
                <div class="small-box" style="background-color: #A23F5C; color: white;">
                    <div class="inner">
                        <h3><?= esc($total_users) ?></h3>
                        <p>Admin Users</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <a href="<?= base_url('admin/users') ?>" class="small-box-footer">
                        More info <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>