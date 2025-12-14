<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Routes</h4>
    <a href="<?= base_url('routes/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Route
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>Route Name</th>
                        <th>Origin</th>
                        <th>Destination</th>
                        <th>Distance</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($routes as $route): ?>
                    <tr>
                        <td><?= esc($route['route_name']) ?></td>
                        <td><?= esc($route['origin']) ?></td>
                        <td><?= esc($route['destination']) ?></td>
                        <td><?= number_format($route['distance_km']) ?> km</td>
                        <td>
                            <span class="badge bg-<?= $route['status'] === 'active' ? 'success' : 'secondary' ?>">
                                <?= ucfirst($route['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= base_url('routes/edit/' . $route['id']) ?>" class="btn btn-sm btn-outline-primary btn-action">
                                <i class="bi bi-pencil"></i>
                            </a>
                            
                            <form action="<?= base_url('routes/delete/' . $route['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Are you sure?')">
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