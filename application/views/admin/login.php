<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Smart Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #142b49 0%, #245184 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 410px;
            background: #fff;
            border-radius: 14px;
            padding: 36px 32px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.25);
        }
        .brand-badge {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background: #142b49;
            color: #f4b544;
            display: grid;
            place-items: center;
            font-size: 24px;
            margin: 0 auto 14px;
        }
        .btn-login {
            background: #142b49;
            color: #fff;
            font-weight: 600;
            padding: 11px;
            border-radius: 8px;
        }
        .btn-login:hover {
            background: #245184;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="login-card">
    <div class="text-center mb-4">
        <div class="brand-badge">
            <i class="fas fa-book-open"></i>
        </div>
        <h4 class="fw-bold mb-1" style="color:#142b49;">Smart Library</h4>
        <p class="text-muted small mb-0">Admin Portal Login</p>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger py-2 small"><?= html_escape($this->session->flashdata('error')) ?></div>
    <?php endif; ?>

    <?= validation_errors('<div class="alert alert-danger py-2 small">', '</div>') ?>

    <?= form_open('admin/login') ?>
        <div class="mb-3">
            <label class="form-label small fw-semibold">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter username" value="<?= set_value('username') ?>" required>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        <button type="submit" class="btn btn-login w-100">
            <i class="fas fa-right-to-bracket me-2"></i>Sign In
        </button>
    <?= form_close() ?>

    <div class="mt-4 text-center text-muted small">
        Default Login: <strong>admin</strong> / <strong>admin123</strong>
    </div>
</div>
</body>
</html>
