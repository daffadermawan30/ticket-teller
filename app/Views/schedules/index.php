<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Schedules</h4>
    <a href="<?= base_url('schedules/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Schedule
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>Train</th>
                        <th>Route</th>
                        <th>Departure</th>
                        <th>Arrival</th>
                        <th>Price</th>
                        <th>Available</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($schedules as $schedule): ?>
                    <tr>
                        <td>
                            <strong><?= esc($schedule['train_name'] ?? '-') ?></strong><br>
                            <small class="text-muted"><?= esc($schedule['train_number'] ?? '') ?></small>
                        </td>
                        <td><?= esc($schedule['origin'] ?? '-') ?> - <?= esc($schedule['destination'] ?? '-') ?></td>
                        <td><?= date('M j, Y H:i', strtotime($schedule['departure_time'])) ?></td>
                        <td><?= date('M j, Y H:i', strtotime($schedule['arrival_time'])) ?></td>
                        <td>Rp <?= number_format($schedule['base_price'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge bg-<?= $schedule['available_seats'] > 10 ? 'success' : 'warning' ?>">
                                <?= $schedule['available_seats'] ?> seats
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= $schedule['status'] === 'active' ? 'success' : 'secondary' ?>">
                                <?= ucfirst($schedule['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= base_url('schedules/edit/' . $schedule['id']) ?>" class="btn btn-sm btn-outline-primary btn-action">
                                <i class="bi bi-pencil"></i>
                            </a>
                            
                            <form action="<?= base_url('schedules/generate-seats/' . $schedule['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Regenerate seats? This will reset all seats.')">
                                <button type="submit" class="btn btn-sm btn-outline-info btn-action" title="Regenerate Seats">
                                    <i class="bi bi-grid-3x3"></i>
                                </button>
                            </form>
                            
                            <form action="<?= base_url('schedules/delete/' . $schedule['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Are you sure?')">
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