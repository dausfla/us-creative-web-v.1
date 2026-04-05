<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><?= isset($gallery) ? 'Edit Image' : 'Add Image' ?></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/gallery') ?>">Gallery</a></li>
                    <li class="breadcrumb-item active"><?= isset($gallery) ? 'Edit' : 'Add' ?></li>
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

        <?php if (validation_list_errors()): ?>
            <div class="alert alert-danger">
                <?= validation_list_errors() ?>
            </div>
        <?php endif; ?>

        <form action="<?= isset($gallery) ? base_url('admin/gallery/update/' . $gallery['id']) : base_url('admin/gallery/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <?php if (isset($gallery)): ?>
                <!-- POST for update - no _method spoofing -->
            <?php endif; ?>
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><?= isset($gallery) ? 'Update' : 'Add New' ?> Gallery Image</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control <?= validation_show_error('title') ? 'is-invalid' : '' ?>"
                                    value="<?= old('title', $gallery['title'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Image <span class="text-danger">*</span></label>
                                <input type="file" name="image" class="form-control <?= validation_show_error('image') ? 'is-invalid' : '' ?>" accept="image/*">
                                <?php if (isset($gallery)): ?>
                                    <img src="<?= base_url('uploads/gallery/' . $gallery['image']) ?>" class="img-thumbnail mt-2" style="max-width: 200px;">
                                <?php endif; ?>
                                <small>JPG, PNG, max 2MB</small>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="<?= base_url('admin/gallery') ?>" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary" style="background-color: #FFB346; border-color: #FFB346;">
                                <?= isset($gallery) ? 'Update' : 'Add' ?> Image
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>