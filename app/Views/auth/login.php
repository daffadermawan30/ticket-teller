<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Train POS System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 100%);
        }
        .login-card {
            max-width: 400px;
            margin: 0 auto;
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .login-header {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 100%);
            color: white;
            padding: 2rem;
            text-align: center;
            border-radius: 1rem 1rem 0 0;
        }
        .login-body {
            padding: 2rem;
            background: white;
            border-radius: 0 0 1rem 1rem;
        }
        .form-control:focus {
            border-color: #2d5a87;
            box-shadow: 0 0 0 0.2rem rgba(45, 90, 135, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 100%);
            border: none;
            padding: 0.75rem;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #2d5a87 0%, #1e3a5f 100%);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="login-header">
                <i class="bi bi-train-front" style="font-size: 3rem;"></i>
                <h3 class="mt-3 mb-0">Train POS System</h3>
                <p class="mb-0 mt-2 opacity-75">Point of Sale & Ticket Management</p>
            </div>
            <div class="login-body">
                <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
                <?php endif; ?>

                <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    <?= session()->getFlashdata('success') ?>
                </div>
                <?php endif; ?>

                <form action="<?= site_url('login'); ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" name="username" placeholder="Enter username" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-login w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </button>
                </fphporm>

                <div class="mt-4 text-center text-muted small">
                    <p class="mb-1">Default credentials:</p>
                    <p class="mb-0"><strong>Admin:</strong> admin / admin123</p>
                    <p class="mb-0"><strong>Cashier:</strong> cashier / cashier123</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
