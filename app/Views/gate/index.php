<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <h3 class="mb-4"><i class="bi bi-person-badge-fill"></i> Gate Control (Conductor)</h3>

    <?php if(empty($schedules)): ?>
        <div class="alert alert-info">
            No trains scheduled for today (<?= date('d M Y') ?>).
        </div>
    <?php else: ?>
        <p class="text-muted">Select the train schedule you are managing today:</p>
        <div class="row">
            <?php foreach($schedules as $sched): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title fw-bold text-primary mb-0"><?= esc($sched['train_name']) ?></h5>
                            <span class="badge bg-dark"><?= date('H:i', strtotime($sched['departure_time'])) ?></span>
                        </div>
                        
                        <p class="card-text mb-1">
                            <i class="bi bi-geo-alt text-muted"></i> 
                            <?= esc($sched['origin']) ?> &rarr; <?= esc($sched['destination']) ?>
                        </p>
                        <p class="card-text text-muted small">
                            ID Jadwal: #<?= $sched['id'] ?>
                        </p>

                        <a href="<?= base_url('gate/manifest/' . $sched['id']) ?>" class="btn btn-primary w-100 mt-3">
                            <i class="bi bi-list-check me-2"></i> Open Manifest
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>