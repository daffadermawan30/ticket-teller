<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Edit Schedule</h4>
    <a href="<?= base_url('schedules') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('schedules/update/' . $schedule['id']) ?>" method="post">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Train <span class="text-danger">*</span></label>
                        <select class="form-select" name="train_id" required>
                            <?php foreach($trains as $train): ?>
                            <option value="<?= $train['id'] ?>" <?= $schedule['train_id'] == $train['id'] ? 'selected' : '' ?>><?= esc($train['train_name']) ?> (<?= esc($train['train_number']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Route <span class="text-danger">*</span></label>
                        <select class="form-select" name="route_id" required>
                            <?php foreach($routes as $route): ?>
                            <option value="<?= $route['id'] ?>" <?= $schedule['route_id'] == $route['id'] ? 'selected' : '' ?>><?= esc($route['route_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Departure Time <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" name="departure_time" value="<?= date('Y-m-d\TH:i', strtotime($schedule['departure_time'])) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Arrival Time <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" name="arrival_time" value="<?= date('Y-m-d\TH:i', strtotime($schedule['arrival_time'])) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Base Price <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" name="base_price" value="<?= $schedule['base_price'] ?>" required min="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="active" <?= $schedule['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $schedule['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Update Schedule
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>