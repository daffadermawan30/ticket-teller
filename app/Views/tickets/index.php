<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Ticket Orders</h4>
    <a href="<?= base_url('tickets/order') ?>" class="btn btn-primary">
        <i class="bi bi-ticket-perforated me-1"></i> New Booking
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>Booking Code</th>
                        <th>Passenger</th>
                        <th>Route</th>
                        <th>Train</th>
                        <th>Departure</th>
                        <th>Seats</th>
                        <th>Total</th>
                        <th>Payment</th> <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): ?>
                    <tr>
                        <td><code><?= esc($order['booking_code']) ?></code></td>
                        <td><?= esc($order['passenger_name']) ?></td>
                        <td><?= esc($order['origin'] ?? '-') ?> - <?= esc($order['destination'] ?? '-') ?></td>
                        <td><?= esc($order['train_name'] ?? '-') ?></td>
                        <td><?= isset($order['departure_time']) ? date('M j, Y H:i', strtotime($order['departure_time'])) : '-' ?></td>
                        <td><?= $order['total_seats'] ?></td>
                        <td>Rp <?= number_format($order['total_price'], 0, ',', '.') ?></td>
                        
                        <td>
                            <?php if(!empty($order['payment_method'])): ?>
                                <span class="badge bg-info text-dark">
                                    <?= ucfirst($order['payment_method']) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php
                            $statusColors = ['pending' => 'warning', 'confirmed' => 'success', 'cancelled' => 'danger'];
                            ?>
                            <span class="badge bg-<?= $statusColors[$order['booking_status']] ?? 'secondary' ?>">
                                <?= ucfirst($order['booking_status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= base_url('tickets/view/' . $order['id']) ?>" class="btn btn-sm btn-outline-primary btn-action">
                                <i class="bi bi-eye"></i>
                            </a>
                            
                            <?php if($order['booking_status'] === 'pending'): ?>
                            <a href="<?= base_url('tickets/payment/' . $order['id']) ?>" class="btn btn-sm btn-outline-success btn-action">
                                <i class="bi bi-credit-card"></i>
                            </a>
                            
                            <form action="<?= base_url('tickets/cancel/' . $order['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-action">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>