<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <h4 class="mb-0">Ticket Details</h4>
    <div>
        <?php if($order['booking_status'] === 'confirmed' && $order['check_in_status'] !== 'checked_in'): ?>
            <form action="<?= base_url('tickets/refund/' . $order['id']) ?>" method="post" class="d-inline" 
                  onsubmit="return confirm('WARNING: This will CANCEL the ticket and release the seats.\n\nTo RESCHEDULE: Refund this ticket first, then book a new one.\n\nContinue Refund?')">
                <button type="submit" class="btn btn-danger me-2">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Refund / Reschedule
                </button>
            </form>
        <?php endif; ?>

        <button onclick="window.print()" class="btn btn-primary me-2">
            <i class="bi bi-printer-fill me-1"></i> Print Boarding Pass
        </button>
        <a href="<?= base_url('tickets') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-10">

        <div class="card border-0 shadow-lg overflow-hidden printable-area mb-4">
            <div class="card-header bg-primary text-white p-4" style="-webkit-print-color-adjust: exact;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 text-uppercase fw-bold" style="letter-spacing: 2px;">E-Boarding Pass</h5>
                        <small class="opacity-75">Train Ticketing System</small>
                    </div>
                    <div class="text-end">
                        <h3 class="mb-0 fw-bold"><?= esc($order['booking_code']) ?></h3>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-0">
                <div class="row g-0">
                    <div class="col-8 p-4 border-end">
                        <div class="row mb-4">
                            <div class="col-6">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Passenger</small>
                                <h5 class="mb-0 text-primary text-uppercase"><?= esc($order['passenger_name']) ?></h5>
                                <small class="text-muted"><?= esc($order['passenger_id_number'] ?? '-') ?></small>
                            </div>
                            <div class="col-6">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Train</small>
                                <h5 class="mb-0"><?= esc($order['train_name'] ?? 'ARGO WILIS') ?></h5>
                                <small class="text-muted"><?= esc($order['train_number'] ?? '-') ?></small>
                            </div>
                        </div>

                        <div class="row mb-4 bg-light rounded p-3 mx-0" style="-webkit-print-color-adjust: exact;">
                            <div class="col-5">
                                <small class="text-muted d-block" style="font-size: 0.7rem;">Origin</small>
                                <h4 class="mb-0"><?= esc($order['origin'] ?? 'JKT') ?></h4>
                                <small class="text-primary fw-bold">
                                    <?= isset($order['departure_time']) ? date('H:i', strtotime($order['departure_time'])) : '--:--' ?>
                                </small>
                                <div class="small text-muted"><?= isset($order['departure_time']) ? date('d M Y', strtotime($order['departure_time'])) : '-' ?></div>
                            </div>
                            <div class="col-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-arrow-right fs-4 text-muted"></i>
                            </div>
                            <div class="col-5 text-end">
                                <small class="text-muted d-block" style="font-size: 0.7rem;">Destination</small>
                                <h4 class="mb-0"><?= esc($order['destination'] ?? 'SBY') ?></h4>
                                <small class="text-primary fw-bold">
                                    <?= isset($order['arrival_time']) ? date('H:i', strtotime($order['arrival_time'])) : '--:--' ?>
                                </small>
                                <div class="small text-muted"><?= isset($order['arrival_time']) ? date('d M Y', strtotime($order['arrival_time'])) : '-' ?></div>
                            </div>
                        </div>

                        <div>
                            <small class="text-muted text-uppercase fw-bold mb-2 d-block" style="font-size: 0.7rem;">Seats (<?= $order['total_seats'] ?>)</small>
                            <div class="d-flex flex-wrap gap-2">
                                <?php if(!empty($order['seats'])): ?>
                                    <?php foreach($order['seats'] as $seat): ?>
                                        <span class="badge bg-dark fs-6 px-3 py-2 rounded-pill" style="border: 1px solid #000; color: #fff !important; -webkit-print-color-adjust: exact;">
                                            <?= esc($seat['seat_number']) ?>
                                        </span>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-4 bg-white p-4 d-flex flex-column align-items-center justify-content-center text-center">
                        <small class="text-muted mb-3 text-uppercase fw-bold" style="font-size: 0.7rem;">Scan at Gate</small>
                        
                        <?php if($order['booking_status'] === 'confirmed'): ?>
                            <div id="qrcode" class="mb-3 border p-2 rounded"></div>
                            <p class="small text-muted mb-0 font-monospace"><?= esc($order['booking_code']) ?></p>
                            <div class="text-success mt-2 small fw-bold">
                                <i class="bi bi-check-circle-fill"></i> PAID & VALID
                            </div>
                        <?php else: ?>
                            <div class="bg-light border rounded p-4 mb-3 d-flex align-items-center justify-content-center" style="width: 140px; height: 140px;">
                                <i class="bi bi-lock-fill text-secondary" style="font-size: 3rem;"></i>
                            </div>
                            <p class="small text-muted mb-0 font-monospace"><?= esc($order['booking_code']) ?></p>
                            <div class="text-danger mt-2 small fw-bold">
                                NOT PAID / INVALID
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="card-footer bg-light p-3 small text-muted d-flex justify-content-between" style="-webkit-print-color-adjust: exact;">
                <span>Ordered: <?= date('d M Y, H:i', strtotime($order['created_at'])) ?></span>
                <span>Total Paid: <strong>Rp <?= number_format($order['total_price'], 0, ',', '.') ?></strong></span>
            </div>
        </div>

        <div class="card no-print mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0 text-muted">Transaction Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Payment Method:</strong> <?= ucfirst($order['saved_payment_method'] ?? $order['payment_method'] ?? '-') ?></p>
                        <p><strong>Transaction Status:</strong> 
                            <span class="badge bg-<?= $order['booking_status'] == 'confirmed' ? 'success' : 'warning' ?>">
                                <?= ucfirst($order['booking_status']) ?>
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Payment Proof:</strong></p>
                        <?php if(!empty($order['payment_proof_path'])): ?>
                            <div class="border p-2 rounded d-inline-block bg-light">
                                <img src="<?= base_url($order['payment_proof_path']) ?>" 
                                     alt="Payment Proof" 
                                     class="img-fluid rounded border"
                                     style="max-height: 200px; cursor: pointer;"
                                     onclick="window.open(this.src, '_blank')">
                                <br>
                                <small class="text-muted"><i class="bi bi-zoom-in"></i> Click to enlarge</small>
                            </div>
                        <?php else: ?>
                            <span class="text-muted fst-italic">
                                <?php if($order['saved_payment_method'] == 'cash'): ?>
                                    Cash Payment (No proof needed)
                                <?php else: ?>
                                    No proof uploaded
                                <?php endif; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    @media print {
        body * { visibility: hidden; }
        .sidebar, .top-navbar, .no-print { display: none !important; }
        .printable-area, .printable-area * { visibility: visible; }
        .printable-area { 
            position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 0; 
            border: 1px solid #ccc !important; box-shadow: none !important;
        }
        .bg-primary { background-color: #0d6efd !important; color: white !important; }
        .bg-light { background-color: #f8f9fa !important; }
        .bg-dark { background-color: #212529 !important; color: white !important; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<?php if($order['booking_status'] === 'confirmed'): ?>
<script>
    new QRCode(document.getElementById("qrcode"), {
        text: "<?= $order['booking_code'] ?>",
        width: 140,
        height: 140,
        colorDark : "#000000",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });
</script>
<?php endif; ?>
<?= $this->endSection() ?>