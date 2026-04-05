<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Company Profile</h1>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>✓ SUCCESS!</strong> Profile has been updated and synced across all pages!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- CURRENT INFORMATION SECTION -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle me-2"></i>Informasi Saat Ini (Database ID=1)</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center mb-4">
                                <div class="profile-logo-preview mb-3">
                                    <?php if (!empty($profile['logo'])): ?>
                                        <img src="<?= base_url('uploads/profile/' . $profile['logo']) ?>" alt="Current Logo" class="img-fluid rounded shadow" style="max-width: 150px; max-height: 150px;">
                                    <?php else: ?>
                                        <div class="bg-light rounded p-4 d-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                                            <i class="fas fa-image fa-3x text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <h5 class="fw-bold"><?= esc($profile['company_name'] ?? 'No Name') ?></h5>
                            </div>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Description:</strong><br>
                                        <span class="text-muted"><?= esc(substr($profile['description'] ?? 'No description', 0, 100)) ?>...</span>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Email:</strong> <?= esc($profile['email'] ?? 'No email') ?><br>
                                        <strong>Phone:</strong> <?= esc($profile['phone'] ?? 'No phone') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- UPDATE FORM -->
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Update Profile</h3>
                    </div>
                    <form action="<?= base_url('admin/profile/update') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="card-body">
                            <div class="form-group mb-4">
                                <label for="company_name" class="form-label fw-bold">Company Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" id="company_name" name="company_name" value="<?= esc($profile['company_name'] ?? 'US Creative') ?>" required>
                            </div>

                            <div class="form-group mb-4">
                                <label for="logo" class="form-label fw-bold">Logo Image</label>
                                <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                                <?php if (!empty($profile) && isset($profile['logo']) && $profile['logo']): ?>
                                    <div class="mt-3 p-3 bg-light rounded">
                                        <img src="<?= base_url('uploads/profile/' . esc($profile['logo'])) ?>" alt="Current Logo" class="img-thumbnail" style="max-width: 120px; max-height: 120px;">
                                        <small class="text-muted d-block mt-1">Current: <?= esc($profile['logo']) ?></small>
                                    </div>
                                <?php else: ?>
                                    <div class="mt-2 text-muted">
                                        <small>No logo uploaded yet</small>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email" class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control form-control-lg" id="email" name="email" value="<?= esc($profile['email'] ?? '') ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone" class="form-label fw-bold">Phone</label>
                                        <input type="tel" class="form-control form-control-lg" id="phone" name="phone" value="<?= esc($profile['phone'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4 mt-2">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="address" class="form-label fw-bold">Address</label>
                                        <textarea class="form-control" id="address" name="address" rows="3"><?= esc($profile['address'] ?? '') ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="description" class="form-label fw-bold">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="3"><?= esc($profile['description'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4 mt-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="vision" class="form-label fw-bold">Vision</label>
                                        <textarea class="form-control" id="vision" name="vision" rows="3"><?= esc($profile['vision'] ?? '') ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="mission" class="form-label fw-bold">Mission</label>
                                        <textarea class="form-control" id="mission" name="mission" rows="3"><?= esc($profile['mission'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer mt-4">
                                <button type="submit" class="btn btn-primary btn-lg px-5 py-2 fw-bold" style="background: linear-gradient(45deg, #FFB346, #A23F5C) !important; border: none;">
                                    <i class="fas fa-save me-2"></i>Update Profile
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>