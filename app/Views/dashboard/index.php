<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php 
    // Ambil Role User dari Session
    $role = session()->get('role'); 
?>

<?php if ($role === 'admin'): ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">Station Overview (Admin)</h4>
            <p class="text-muted mb-0">Welcome back, <?= esc(session()->get('name')) ?></p>
        </div>
        <span class="text-muted border px-3 py-1 rounded bg-white">
            <i class="bi bi-calendar-event me-2"></i> <?= date('l, F j, Y') ?>
        </span>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stat-card primary p-3 h-100">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Tickets Sold</p>
                        <h3 class="mb-0"><?= number_format($stats['tickets_sold']) ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded d-flex align-items-center">
                        <i class="bi bi-ticket-perforated-fill text-primary fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card success p-3 h-100">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Revenue</p>
                        <h3 class="mb-0">Rp <?= number_format($stats['revenue'], 0, ',', '.') ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded d-flex align-items-center">
                        <i class="bi bi-currency-dollar text-success fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card warning p-3 h-100">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Pending</p>
                        <h3 class="mb-0"><?= number_format($stats['pending_orders']) ?></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded d-flex align-items-center">
                        <i class="bi bi-hourglass-split text-warning fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card info p-3 h-100">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Checked-in</p>
                        <h3 class="mb-0"><?= number_format($stats['checked_in']) ?></h3>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded d-flex align-items-center">
                        <i class="bi bi-person-check-fill text-info fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card h-100 text-center p-4 shadow-sm border-0">
                <div class="mb-3">
                    <i class="bi bi-plus-circle text-primary" style="font-size: 2.5rem;"></i>
                </div>
                <h5>Book New Ticket</h5>
                <p class="text-muted small">Reservasi tiket untuk penumpang manual</p>
                <a href="<?= base_url('tickets/order') ?>" class="btn btn-primary w-100">Go to Booking</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center p-4 shadow-sm border-0">
                <div class="mb-3">
                    <i class="bi bi-qr-code-scan text-dark" style="font-size: 2.5rem;"></i>
                </div>
                <h5>Gate Check-in</h5>
                <p class="text-muted small">Monitor scan tiket penumpang</p>
                <a href="<?= base_url('gate') ?>" class="btn btn-dark w-100">Open Gate Scanner</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center p-4 shadow-sm border-0">
                <div class="mb-3">
                    <i class="bi bi-printer text-secondary" style="font-size: 2.5rem;"></i>
                </div>
                <h5>Reports</h5>
                <p class="text-muted small">Cetak laporan harian stasiun</p>
                <a href="<?= base_url('reports') ?>" class="btn btn-outline-secondary w-100">View Reports</a>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Recent Bookings</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Booking Code</th>
                            <th>Passenger</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($recent_orders)): ?>
                            <?php foreach($recent_orders as $order): ?>
                            <tr>
                                <td><code class="text-primary"><?= esc($order['booking_code']) ?></code></td>
                                <td><?= esc($order['passenger_name']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $order['booking_status'] === 'confirmed' ? 'success' : 'warning' ?>">
                                        <?= ucfirst($order['booking_status']) ?>
                                    </span>
                                </td>
                                <td><?= date('d M H:i', strtotime($order['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center text-muted">No recent bookings found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php endif; ?>


<?php if ($role === 'conductor'): ?>

    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h4 class="mb-1"><i class="bi bi-person-badge"></i> Conductor Dashboard</h4>
            <p class="text-muted mb-0">Officer: <strong><?= esc(session()->get('name')) ?></strong></p>
        </div>
        <span class="text-muted bg-white px-3 py-2 rounded shadow-sm">
            <?= date('l, d M Y') ?>
        </span>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow border-0 h-100">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <span class="bg-primary bg-opacity-10 p-4 rounded-circle d-inline-block">
                            <i class="bi bi-qr-code-scan text-primary" style="font-size: 4rem;"></i>
                        </span>
                    </div>
                    
                    <h3 class="fw-bold text-dark">Gate Control</h3>
                    <p class="text-muted mb-4">
                        Scan passenger QR Codes, check digital manifest, and validate boarding status.
                    </p>
                    
                    <a href="<?= base_url('gate') ?>" class="btn btn-primary btn-lg w-100 py-3 fw-bold rounded-pill">
                        <i class="bi bi-box-arrow-in-right me-2"></i> OPEN GATE APP
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0 mb-4 bg-light">
                <div class="card-body">
                    <h5 class="card-title fw-bold"><i class="bi bi-info-circle-fill text-info me-2"></i> Instructions</h5>
                    <ul class="text-muted small mt-3 mb-0 ps-3">
                        <li class="mb-2">Ensure you select the correct <strong>Train Schedule</strong> before scanning.</li>
                        <li class="mb-2">Use the <strong>Passenger Manifest</strong> to check manual check-ins if QR scan fails.</li>
                        <li class="mb-2">Green status means "Checked In", Grey means "Not Yet Arrived".</li>
                        <li>Contact Admin if you encounter invalid tickets.</li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-secondary bg-opacity-10 p-3 rounded">
                        <i class="bi bi-clock-history text-secondary fs-4"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-0">Need a break?</h6>
                        <small class="text-muted">Don't forget to logout when your shift ends.</small>
                    </div>
                    <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger btn-sm">Logout</a>
                </div>
            </div>
        </div>
    </div>

<?php endif; ?>

<?= $this->endSection() ?>