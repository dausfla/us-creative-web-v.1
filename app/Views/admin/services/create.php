<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Add New Service</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/services') ?>">Services</a></li>
                    <li class="breadcrumb-item active">Add New</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('admin/services/store') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Service Information</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="service_name">Service Name <span class="text-danger">*</span></label>
                                <input type="text" name="service_name" class="form-control" id="service_name" value="<?= old('service_name') ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="description">Description <span class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" id="description" rows="4" required><?= old('description') ?></textarea>
                            </div>
                            <div class="form-group">
                                <label for="icon">Icon Class <span class="text-danger">*</span></label>
                                <input type="text" name="icon" class="form-control" id="icon" value="<?= old('icon') ?>" placeholder="fas fa-cogs" required>
                                <small class="form-text text-muted">Font Awesome class e.g., fas fa-rocket</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-secondary">
                        <div class="card-header">
                            <h3 class="card-title">Actions</h3>
                        </div>
                        <div class="card-body">
                            <a href="<?= base_url('admin/services') ?>" class="btn btn-secondary btn-block mb-3">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-block" style="background-color: #FFB346;">
                                <i class="fas fa-save"></i> Save Service
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>