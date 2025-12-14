<!DOCTYPE html>
<html>
<head>
    <title>Train Transaction Report</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #2d5a87; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #2d5a87; text-transform: uppercase; }
        .meta { font-size: 9px; color: #666; margin-bottom: 15px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        
        th { 
            background-color: #2d5a87; 
            color: white; 
            font-weight: bold; 
            text-transform: uppercase;
            font-size: 9px;
        }
        
        tr:nth-child(even) { background-color: #f9f9f9; }
        
        .amount { text-align: right; font-family: 'Courier New', monospace; }
        .center { text-align: center; }
        .status-completed { color: green; }
        .status-cancelled { color: red; }
        .total-row td { background-color: #eee; font-weight: bold; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Train Ticketing Sales Report</h2>
        <p>Generated on: <?= $generated_at ?></p>
    </div>

    <div class="meta">
        <strong>Period:</strong> <?= $filters['start_date'] ?? 'All' ?> to <?= $filters['end_date'] ?? 'All' ?> <br>
        <strong>Type:</strong> <?= ucfirst($filters['transaction_type'] ?? 'All Types') ?>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="10%">Date</th>
                <th width="12%">Booking Code</th>
                <th width="15%">Passenger</th>
                <th width="15%">Train Info</th>
                <th width="15%">Route</th>
                <th width="10%">Departure</th>
                <th width="5%">Seats</th>
                <th width="7%">Status</th>
                <th width="12%" style="text-align:right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grandTotal = 0; 
            $no = 1;
            ?>
            <?php foreach($transactions as $t): ?>
            <tr>
                <td class="center"><?= $no++ ?></td>
                <td><?= date('d/m H:i', strtotime($t['transaction_date'])) ?></td>
                <td style="font-weight:bold; font-size:9px;"><?= $t['booking_code'] ?? '-' ?></td>
                <td><?= $t['passenger_name'] ?? $t['customer_name'] ?></td>
                <td>
                    <?= $t['train_name'] ?? '-' ?><br>
                    <small style="color:#666"><?= $t['train_number'] ?? '' ?></small>
                </td>
                <td>
                    <?= $t['origin'] ?? '?' ?> &rarr; <?= $t['destination'] ?? '?' ?>
                </td>
                <td><?= isset($t['departure_time']) ? date('d/m H:i', strtotime($t['departure_time'])) : '-' ?></td>
                <td class="center"><?= $t['total_seats'] ?? 0 ?></td>
                <td>
                    <span class="<?= $t['status'] == 'completed' ? 'status-completed' : ($t['status'] == 'cancelled' ? 'status-cancelled' : '') ?>">
                        <?= ucfirst($t['status']) ?>
                    </span>
                </td>
                <td class="amount">
                    Rp <?= number_format($t['total_amount'], 0, ',', '.') ?>
                </td>
            </tr>
            <?php 
                if($t['status'] == 'completed') $grandTotal += $t['total_amount']; 
            ?>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="9" style="text-align:right;">NET REVENUE (Completed Only)</td>
                <td class="amount">Rp <?= number_format($grandTotal, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>
    
    <div style="margin-top: 30px; font-size: 9px; color: #888; text-align: center;">
        End of Report - System Generated
    </div>
</body>
</html>