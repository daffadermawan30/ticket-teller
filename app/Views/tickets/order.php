<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Book Train Ticket</h4>
    <a href="<?= base_url('tickets') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<form action="<?= base_url('tickets/process-order') ?>" method="post" id="bookingForm">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Select Schedule</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($schedules)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i> No upcoming schedules available.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th width="5%">Select</th>
                                        <th>Train</th>
                                        <th>Route</th>
                                        <th>Departure</th>
                                        <th>Arrival</th>
                                        <th>Price</th>
                                        <th>Available</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($schedules as $schedule): ?>
                                        <?php
                                        // Logika Cek Full Booked
                                        $isFull = $schedule['available_seats'] <= 0;
                                        $rowClass = $isFull ? 'table-secondary text-muted' : '';
                                        ?>
                                        <tr class="<?= $rowClass ?>">
                                            <td class="text-center">
                                                <input type="radio"
                                                    name="schedule_id"
                                                    value="<?= $schedule['id'] ?>"
                                                    class="form-check-input schedule-radio"
                                                    data-price="<?= $schedule['base_price'] ?>"
                                                    <?= $isFull ? 'disabled' : '' ?> required>
                                            </td>
                                            <td>
                                                <strong><?= esc($schedule['train_name']) ?></strong><br>
                                                <small class="text-muted"><?= esc($schedule['train_number']) ?></small>
                                            </td>
                                            <td>
                                                <?= esc($schedule['origin']) ?> <i class="bi bi-arrow-right small mx-1"></i> <?= esc($schedule['destination']) ?>
                                            </td>
                                            <td><?= date('M j, Y H:i', strtotime($schedule['departure_time'])) ?></td>
                                            <td><?= date('M j, Y H:i', strtotime($schedule['arrival_time'])) ?></td>
                                            <td class="fw-bold text-primary">
                                                Rp <?= number_format($schedule['base_price'], 0, ',', '.') ?>
                                            </td>
                                            <td>
                                                <?php if ($isFull): ?>
                                                    <span class="badge bg-danger">SOLD OUT</span>
                                                <?php else: ?>
                                                    <span class="badge bg-<?= $schedule['available_seats'] > 10 ? 'success' : 'warning' ?>">
                                                        <?= $schedule['available_seats'] ?> seats
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card mb-4" id="seatSelection" style="display: none;">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Select Seats</h5>
                </div>
                <div class="card-body">
                    <div id="seatContainer" class="row g-2"></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Passenger Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Passenger Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="passenger_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ID Number</label>
                        <input type="text" class="form-control" name="passenger_id_number" placeholder="KTP/Passport number">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="tel" class="form-control" name="passenger_phone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="passenger_email">
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Booking Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Selected Seats:</span>
                        <span id="selectedSeatsCount">0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong class="text-primary" id="totalPrice">Rp 0</strong>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select class="form-select" name="payment_method">
                            <option value="pending">Pay Later</option>
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="transfer">Bank Transfer</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" id="bookBtn" disabled>
                        <i class="bi bi-ticket-perforated me-1"></i> Book Ticket
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div id="seatInputs"></div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let selectedSeats = [];
    let basePrice = 0;

    document.querySelectorAll('.schedule-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            basePrice = parseFloat(this.dataset.price);
            selectedSeats = [];
            updateSummary();
            loadSeats(this.value);
        });
    });

    function loadSeats(scheduleId) {
        document.getElementById('seatSelection').style.display = 'block';
        document.getElementById('seatContainer').innerHTML = '<p class="text-muted text-center"><i class="bi bi-arrow-clockwise"></i> Loading seats...</p>';

        // Menggunakan base_url yang benar
        const url = '<?= base_url('tickets/seats') ?>/' + scheduleId;
        console.log("Requesting seats from:", url); // Cek Console browser jika masih error

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    // Jika error 404 atau 500, lempar error dengan statusnya
                    throw new Error(response.status + ' ' + response.statusText);
                }
                return response.json();
            })
            .then(data => {
                if (data.error) {
                    throw new Error(data.error);
                }
                renderSeats(data.seats);
            })
            .catch(error => {
                console.error('Error fetching seats:', error);
                document.getElementById('seatContainer').innerHTML = `
                <div class="alert alert-danger">
                    <strong>Failed to load seats!</strong><br>
                    Server says: ${error.message} <br>
                    <small>Please check your Route and TicketService.</small>
                </div>`;
            });
    }

    function renderSeats(seats) {
        const container = document.getElementById('seatContainer');

        if (!seats || seats.length === 0) {
            container.innerHTML = '<div class="col-12"><div class="alert alert-warning">No available seats found. Have you clicked "Generate Seats" in the Schedule menu?</div></div>';
            return;
        }

        let html = '';
        seats.forEach(seat => {
            // Logika warna kursi berdasarkan kelas
            let classColor = 'secondary';
            if (seat.seat_class === 'executive') classColor = 'primary'; // Biru
            if (seat.seat_class === 'business') classColor = 'info'; // Biru Muda
            if (seat.seat_class === 'economy') classColor = 'success'; // Hijau

            html += `
            <div class="col-auto">
                <button type="button" class="btn btn-outline-${classColor} seat-btn" 
                        data-id="${seat.id}" 
                        data-number="${seat.seat_number}"
                        data-modifier="${seat.price_modifier}"
                        style="width: 75px; height: 65px; margin-bottom: 5px;">
                    <small style="font-size: 0.65rem; display:block; opacity:0.8;">${seat.seat_class.toUpperCase().substr(0,3)}</small>
                    <strong style="font-size: 0.9rem;">${seat.seat_number}</strong>
                </button>
            </div>
        `;
        });
        container.innerHTML = html;

        // Event Listener untuk klik kursi
        document.querySelectorAll('.seat-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const seatId = parseInt(this.dataset.id);
                const seatNumber = this.dataset.number;
                const modifier = parseFloat(this.dataset.modifier);

                if (this.classList.contains('active')) {
                    // Unselect
                    this.classList.remove('active', 'btn-dark', 'text-white');

                    // Balikin warna border asli
                    let originalClass = 'btn-outline-secondary';
                    if (seatNumber.startsWith('E')) originalClass = 'btn-outline-primary';
                    if (seatNumber.startsWith('B')) originalClass = 'btn-outline-info';
                    if (seatNumber.startsWith('K')) originalClass = 'btn-outline-success';
                    this.classList.add(originalClass);

                    selectedSeats = selectedSeats.filter(s => s.id !== seatId);
                } else {
                    // Select
                    // Hapus semua class warna, ganti jadi hitam
                    this.className = 'btn btn-dark seat-btn active text-white';
                    this.style.width = '75px';
                    this.style.height = '65px';
                    this.style.marginBottom = '5px';

                    selectedSeats.push({
                        id: seatId,
                        number: seatNumber,
                        modifier: modifier
                    });
                }
                updateSummary();
            });
        });
    }

    function updateSummary() {
        document.getElementById('selectedSeatsCount').textContent = selectedSeats.length;

        let total = 0;
        selectedSeats.forEach(seat => {
            total += basePrice * seat.modifier;
        });

        document.getElementById('totalPrice').textContent = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('bookBtn').disabled = selectedSeats.length === 0;

        // Update hidden input untuk dikirim ke server
        const seatInputs = document.getElementById('seatInputs');
        seatInputs.innerHTML = '';
        selectedSeats.forEach((seat, index) => {
            seatInputs.innerHTML += `<input type="hidden" name="seat_ids[]" value="${seat.id}">`;
        });
    }
</script>
<?= $this->endSection() ?>