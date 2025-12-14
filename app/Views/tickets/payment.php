<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Confirm Payment</h4>
    <a href="<?= base_url('tickets') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Order Details</h5>
            </div>
            <div class="card-body">
                <p><strong>Booking Code:</strong> <?= esc($order['booking_code']) ?></p>
                <p><strong>Passenger:</strong> <?= esc($order['passenger_name']) ?></p>
                <p><strong>Total Seats:</strong> <?= $order['total_seats'] ?></p>
                <hr>
                <h4 class="text-primary">Total: Rp <?= number_format($order['total_price'], 0, ',', '.') ?></h4>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Payment</h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url('tickets/confirm-payment/' . $order['id']) ?>" method="post" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                        <select class="form-select" name="payment_method" id="paymentMethod" required>
                            <?php 
                                $savedMethod = $order['saved_payment_method'] ?? ''; 
                            ?>
                            <option value="cash" <?= $savedMethod == 'cash' ? 'selected' : '' ?>>Cash (Tunai)</option>
                            <option value="card" <?= $savedMethod == 'card' ? 'selected' : '' ?>>Debit/Credit Card</option>
                            <option value="transfer" <?= $savedMethod == 'transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                            <option value="ewallet" <?= $savedMethod == 'ewallet' ? 'selected' : '' ?>>E-Wallet (QRIS)</option>
                        </select>
                        <small class="text-muted d-block mt-1">
                            <i class="bi bi-info-circle"></i> You can change the payment method here if needed.
                        </small>
                    </div>

                    <div class="mb-3" id="proofSection" style="display: none;">
                        <label class="form-label">Payment Proof (Screenshot) <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" name="payment_proof" accept="image/*">
                        <small class="text-muted">Required for Transfer/E-Wallet</small>
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-lg me-1"></i> Confirm Payment
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const methodSelect = document.getElementById('paymentMethod');
        const proofSection = document.getElementById('proofSection');

        // Fungsi cek metode
        function toggleProof() {
            if (methodSelect.value === 'cash') {
                proofSection.style.display = 'none'; // Sembunyikan kalau Cash
            } else {
                proofSection.style.display = 'block'; // Munculkan kalau Transfer/Card
            }
        }

        // Jalankan saat pertama kali load (agar membaca metode yang tersimpan)
        toggleProof();

        // Jalankan setiap kali user ganti pilihan
        methodSelect.addEventListener('change', toggleProof);
    });
</script>
<?= $this->endSection() ?>