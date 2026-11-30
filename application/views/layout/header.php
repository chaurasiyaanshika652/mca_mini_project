<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? html_escape($title) . ' - ' : ''; ?>Smart Library Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: #1e293b;
            color: #fff;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 12px 18px;
            border-radius: 6px;
            margin-bottom: 4px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: #334155;
            color: #fff;
        }
        .sidebar .brand {
            padding: 20px 18px;
            font-size: 1.15rem;
            font-weight: 700;
            border-bottom: 1px solid #334155;
        }
        .stat-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }
        .main-content {
            padding: 24px;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-0">
            <div class="brand">
                <i class="bi bi-book-half me-2 text-info"></i>Smart Library
            </div>
            <div class="p-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($this->uri->segment(1) == 'dashboard') ? 'active' : ''; ?>" href="<?php echo site_url('dashboard'); ?>">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($this->uri->segment(1) == 'books') ? 'active' : ''; ?>" href="<?php echo site_url('books'); ?>">
                            <i class="bi bi-journal-bookmark me-2"></i> Books
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($this->uri->segment(1) == 'members') ? 'active' : ''; ?>" href="<?php echo site_url('members'); ?>">
                            <i class="bi bi-people me-2"></i> Members
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($this->uri->segment(1) == 'issues' && $this->uri->segment(2) != 'fines') ? 'active' : ''; ?>" href="<?php echo site_url('issues'); ?>">
                            <i class="bi bi-arrow-left-right me-2"></i> Issue / Return
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($this->uri->segment(1) == 'issues' && $this->uri->segment(2) == 'fines') ? 'active' : ''; ?>" href="<?php echo site_url('issues/fines'); ?>">
                            <i class="bi bi-cash-coin me-2"></i> Fine Management
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link text-danger" href="<?php echo site_url('auth/logout'); ?>">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h4 class="mb-0"><?php echo isset($title) ? html_escape($title) : 'Smart Library'; ?></h4>
                <span class="text-muted">
                    <i class="bi bi-person-circle me-1"></i>
                    <?php echo html_escape($this->session->userdata('admin_name')); ?>
                </span>
            </div>

            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo html_escape($this->session->flashdata('success')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo html_escape($this->session->flashdata('error')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
