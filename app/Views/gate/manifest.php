<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-3">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="<?= base_url('gate') ?>" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Back to Schedule</a>
            <h4 class="fw-bold mt-1"><?= esc($schedule['train_name']) ?> (<?= esc($schedule['train_number']) ?>)</h4>
            <span class="text-muted">
                <?= esc($schedule['origin']) ?> &rarr; <?= esc($schedule['destination']) ?> 
            </span>
        </div>
        
        <div class="d-flex gap-2 text-center">
            <div class="bg-white border rounded p-2" style="min-width: 80px;">
                <small class="text-muted" style="font-size:10px;">TOTAL</small>
                <h5 class="m-0 fw-bold"><?= $stats['total'] ?></h5>
            </div>
            <div class="bg-success text-white border rounded p-2" style="min-width: 80px;">
                <small style="font-size:10px;">MASUK</small>
                <h5 class="m-0 fw-bold"><?= $stats['in'] ?></h5>
            </div>
            <div class="bg-light border rounded p-2" style="min-width: 80px;">
                <small class="text-muted" style="font-size:10px;">BELUM</small>
                <h5 class="m-0 fw-bold"><?= $stats['not_in'] ?></h5>
            </div>
        </div>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success shadow-sm mb-3">
            <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger shadow-sm mb-3">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('warning')): ?>
        <div class="alert alert-warning shadow-sm mb-3">
            <i class="bi bi-info-circle-fill me-2"></i> <?= session()->getFlashdata('warning') ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 bg-dark text-white">
                <div class="card-body text-center">
                    <h5 class="mb-3"><i class="bi bi-qr-code-scan"></i> Scan Ticket</h5>
                    
                    <div id="reader" style="width: 100%; display:none; border-radius:10px; overflow:hidden; margin-bottom:15px; background:#000;"></div>
            
                    <button id="toggleScanBtn" class="btn btn-light w-100 mb-3">
                        <i class="bi bi-camera-fill me-2"></i> Open Camera
                    </button>

                    <p class="small text-white-50">OR MANUAL INPUT</p>

                    <form action="<?= base_url('gate/checkin') ?>" method="post" id="checkinForm">
                        <div class="input-group input-group-lg">
                            <input type="text" id="bookingCodeInput" name="booking_code" class="form-control text-center font-monospace" placeholder="TKT-XXXX" required>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Passenger Manifest</h5>
                    <input type="text" id="searchPassenger" class="form-control form-control-sm w-auto" placeholder="Search Name...">
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0" id="manifestTable">
                            <thead class="bg-light sticky-top">
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>Passenger</th>
                                    <th>Seat</th>
                                    <th>Code</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; foreach($orders as $order): ?>
                                <tr class="<?= $order['check_in_status'] == 'checked_in' ? 'bg-success-subtle' : '' ?>">
                                    <td class="ps-4"><?= $no++ ?></td>
                                    <td>
                                        <strong><?= esc($order['passenger_name']) ?></strong><br>
                                        <small class="text-muted"><?= esc($order['passenger_phone']) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-dark fs-6"><?= esc($order['seat_list']) ?></span>
                                    </td>
                                    <td>
                                        <small class="font-monospace text-primary"><?= esc($order['booking_code']) ?></small>
                                    </td>
                                    <td>
                                        <?php if($order['check_in_status'] == 'checked_in'): ?>
                                            <span class="badge bg-success">IN</span>
                                            <small class="d-block text-muted" style="font-size:9px;">
                                                <?= date('H:i', strtotime($order['check_in_time'])) ?>
                                            </small>
                                        <?php else: ?>
                                            <span class="badge bg-secondary opacity-25">OUT</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    const html5QrCode = new Html5Qrcode("reader");
    let isScanning = false;
    const btn = document.getElementById('toggleScanBtn');

    // Toggle Kamera
    btn.addEventListener('click', function() {
        if (isScanning) { stopScanning(); } 
        else { startScanning(); }
    });

    function startScanning() {
        document.getElementById('reader').style.display = 'block';
        btn.innerHTML = '<i class="bi bi-x-circle me-2"></i> Stop Camera';
        btn.classList.replace('btn-light', 'btn-danger');
        
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };
        
        html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess)
        .then(() => { isScanning = true; })
        .catch(err => {
            console.error("Error starting scanner", err);
            alert("Camera permission required.");
        });
    }

    function stopScanning() {
        html5QrCode.stop().then(() => {
            document.getElementById('reader').style.display = 'none';
            btn.innerHTML = '<i class="bi bi-camera-fill me-2"></i> Open Camera';
            btn.classList.replace('btn-danger', 'btn-light');
            isScanning = false;
        }).catch(err => { console.error("Failed to stop scanning", err); });
    }

    function onScanSuccess(decodedText, decodedResult) {
        stopScanning();
        document.getElementById('bookingCodeInput').value = decodedText;
        document.getElementById('checkinForm').submit();
    }

    // Script Search Table Realtime
    document.getElementById('searchPassenger').addEventListener('keyup', function() {
        let searchText = this.value.toLowerCase();
        let rows = document.querySelectorAll('#manifestTable tbody tr');
        rows.forEach(row => {
            let name = row.cells[1].textContent.toLowerCase();
            let code = row.cells[3].textContent.toLowerCase();
            if(name.includes(searchText) || code.includes(searchText)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
<?= $this->endSection() ?>