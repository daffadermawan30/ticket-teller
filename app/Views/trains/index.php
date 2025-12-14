<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Trains</h4>
    <a href="<?= base_url('trains/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Train
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>Train Number</th>
                        <th>Name</th>
                        <th>Capacity</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($trains as $train): ?>
                    <tr>
                        <td><code><?= esc($train['train_number']) ?></code></td>
                        <td><?= esc($train['train_name']) ?></td>
                        <td><?= number_format($train['capacity']) ?> seats</td>
                        <td><?= esc(substr($train['description'] ?? '', 0, 50)) ?></td>
                        <td>
                            <span class="badge bg-<?= $train['status'] === 'active' ? 'success' : 'secondary' ?>">
                                <?= ucfirst($train['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= base_url('trains/edit/' . $train['id']) ?>" class="btn btn-sm btn-outline-primary btn-action">
                                <i class="bi bi-pencil"></i>
                            </a>
                            
                            <form action="<?= base_url('trains/delete/' . $train['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-action">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
