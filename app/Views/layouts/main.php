<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'POS System') ?> - Train POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 250px;
        }
        body {
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 100%);
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-header h4 {
            color: #fff;
            margin: 0;
            font-weight: 600;
        }
        .sidebar-nav {
            padding: 1rem 0;
        }
        .sidebar-nav .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            transition: all 0.2s;
        }
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .sidebar-nav .nav-link i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
        }
        .sidebar-nav .nav-section {
            color: rgba(255,255,255,0.5);
            font-size: 0.75rem;
            text-transform: uppercase;
            padding: 1rem 1.5rem 0.5rem;
            letter-spacing: 0.05em;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        .top-navbar {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 1rem 1.5rem;
        }
        .content-wrapper {
            padding: 1.5rem;
        }
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 0.5rem;
        }
        .stat-card {
            border-left: 4px solid;
        }
        .stat-card.primary { border-left-color: #0d6efd; }
        .stat-card.success { border-left-color: #198754; }
        .stat-card.warning { border-left-color: #ffc107; }
        .stat-card.danger { border-left-color: #dc3545; }
        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <nav class="sidebar">
        <div class="sidebar-header">
            <h4><i class="bi bi-train-front me-2"></i>Train POS</h4>
        </div>
        <div class="sidebar-nav">
            <a href="<?= base_url('dashboard') ?>" class="nav-link <?= uri_string() === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            
            <?php if(in_array(session()->get('role'), ['admin', 'ticketing'])): ?>
                <div class="nav-section">Ticketing</div>
                <a href="<?= base_url('tickets/order') ?>" class="nav-link <?= str_contains(uri_string(), 'tickets/order') ? 'active' : '' ?>">
                    <i class="bi bi-ticket-perforated"></i> Book Ticket
                </a>
                <a href="<?= base_url('tickets') ?>" class="nav-link <?= uri_string() === 'tickets' ? 'active' : '' ?>">
                    <i class="bi bi-journal-bookmark"></i> Orders & Payment
                </a>
            <?php endif; ?>

            <?php if(session()->get('role') === 'admin'): ?>
                <div class="nav-section">Station Master</div>
                <a href="<?= base_url('trains') ?>" class="nav-link <?= str_contains(uri_string(), 'trains') ? 'active' : '' ?>">
                    <i class="bi bi-train-front-fill"></i> Trains
                </a>
                <a href="<?= base_url('routes') ?>" class="nav-link <?= str_contains(uri_string(), 'routes') ? 'active' : '' ?>">
                    <i class="bi bi-signpost-2"></i> Routes
                </a>
                <a href="<?= base_url('schedules') ?>" class="nav-link <?= str_contains(uri_string(), 'schedules') ? 'active' : '' ?>">
                    <i class="bi bi-calendar-week"></i> Schedules
                </a>
                <a href="<?= base_url('users') ?>" class="nav-link <?= str_contains(uri_string(), 'users') ? 'active' : '' ?>">
                    <i class="bi bi-people"></i> Staff Management
                </a>
                <div class="nav-section">Analysis</div>
                <a href="<?= base_url('reports') ?>" class="nav-link <?= str_contains(uri_string(), 'reports') ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-bar-graph"></i> Reports
                </a>
            <?php endif; ?>

            <?php if(in_array(session()->get('role'), ['admin', 'conductor'])): ?>
                <div class="nav-section">Gate Control</div>
                <a href="<?= base_url('gate') ?>" class="nav-link <?= str_contains(uri_string(), 'gate') ? 'active' : '' ?>">
                    <i class="bi bi-qr-code-scan"></i> Check-in Scanner
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="main-content">
        <div class="top-navbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="btn btn-link d-lg-none me-2" id="sidebarToggle">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <form action="<?= base_url('search') ?>" method="get" class="d-none d-md-block">
                    <div class="input-group" style="width: 300px;">
                        <input type="text" class="form-control" name="q" placeholder="Search...">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
            <div class="d-flex align-items-center">
                <span class="me-3 text-muted">
                    <i class="bi bi-person-circle me-1"></i>
                    <?= esc($user['full_name'] ?? $user['username'] ?? 'User') ?>
                    <span class="badge bg-secondary ms-1"><?= esc(ucfirst($user['role'] ?? 'user')) ?></span>
                </span>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>

        <div class="content-wrapper">
            <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });

        $(document).ready(function() {
            if($.fn.DataTable) {
                $('.datatable').DataTable({
                    pageLength: 10,
                    responsive: true
                });
            }
        });
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>