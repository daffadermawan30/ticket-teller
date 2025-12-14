<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Add Train</h4>
    <a href="<?= base_url('trains') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('trains/store') ?>" method="post">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Train Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="train_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Train Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="train_number" required placeholder="e.g., EXP-001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacity <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="capacity" required min="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Save Train
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
