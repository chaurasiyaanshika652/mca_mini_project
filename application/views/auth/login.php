<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Library Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        }
    </style>
</head>
<body>
<div class="card login-card p-4">
    <div class="text-center mb-4">
        <i class="bi bi-book-half text-primary" style="font-size: 2.5rem;"></i>
        <h4 class="mt-2 fw-bold">Smart Library</h4>
        <p class="text-muted small mb-0">Library Management System - Admin Login</p>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger py-2"><?php echo html_escape($this->session->flashdata('error')); ?></div>
    <?php endif; ?>

    <?php echo validation_errors('<div class="alert alert-danger py-2">', '</div>'); ?>

    <?php echo form_open('auth'); ?>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter username" value="<?php echo set_value('username'); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </button>
    <?php echo form_close(); ?>

    <div class="mt-3 text-center text-muted small">
        Default Login: <strong>admin</strong> / <strong>admin123</strong>
    </div>
</div>
</body>
</html>
