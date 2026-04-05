<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Services</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item active">Services</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Manage Services</h3>
                        <div class="card-tools">
                            <a href="<?= base_url('admin/services/create') ?>" class="btn btn-sm btn-primary" style="background: #FFB346; border-color: #FFB346;">
                                <i class="fas fa-plus me-1"></i>Add New Service
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Icon</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($services)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                                <p>No services found. <a href="<?= base_url('admin/services/create') ?>">Add your first service</a></p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($services as $service): ?>
                                            <tr>
                                                <td><?= $service['id'] ?></td>
                                                <td>
                                                    <strong><?= esc($service['service_name']) ?></strong>
                                                </td>
                                                <td><?= esc(substr($service['description'], 0, 60)) ?>...</td>
                                                <td><i class="<?= esc($service['icon']) ?> fa-lg text-primary"></i></td>
                                                <td><?= date('M j, Y', strtotime($service['created_at'])) ?></td>
                                                <td>
                                                    <a href="<?= base_url('admin/services/' . $service['id'] . '/edit') ?>" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="<?= base_url('admin/services/delete/' . $service['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data?')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>