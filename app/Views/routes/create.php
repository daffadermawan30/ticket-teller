<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Add Route</h4>
    <a href="<?= base_url('routes') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('routes/store') ?>" method="post">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Route Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="route_name" required placeholder="e.g., Jakarta - Surabaya">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Origin <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="origin" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Destination <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="destination" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Distance (km)</label>
                        <input type="number" class="form-control" name="distance_km" min="0" step="0.01">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Save Route
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
