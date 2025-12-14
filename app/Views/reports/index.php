<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Reports</h4>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Generate Transaction Report</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('reports/generate') ?>" method="post">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">From Date</label>
                    <input type="date" class="form-control" name="start_date" value="<?= date('Y-m-01') ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">To Date</label>
                    <input type="date" class="form-control" name="end_date" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Transaction Type</label>
                    <select class="form-select" name="transaction_type">
                        <option value="">All Types</option>
                        <option value="ticket_order">Ticket Order</option>
                        <option value="refund">Refund</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Format</label>
                    <select class="form-select" name="format">
                        <option value="pdf">PDF</option>
                        <option value="excel">Excel</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Customer Name</label>
                    <input type="text" class="form-control" name="customer_name" placeholder="Filter by customer name">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-file-earmark-bar-graph me-1"></i> Generate Report
            </button>
        </form>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-file-earmark-pdf text-danger fs-1 mb-3"></i>
                <h5>PDF Reports</h5>
                <p class="text-muted">Generate printable PDF reports with transaction details and summaries.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-file-earmark-excel text-success fs-1 mb-3"></i>
                <h5>Excel Reports</h5>
                <p class="text-muted">Export data to Excel for further analysis and processing.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-funnel text-primary fs-1 mb-3"></i>
                <h5>Filter Options</h5>
                <p class="text-muted">Filter by date range, transaction type, status, and customer.</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>