<?php
$seg2 = $this->uri->segment(2);
$seg3 = $this->uri->segment(3);
?>
<aside class="sidebar" id="sidebar">

    <div class="brand">
        <i class="fas fa-book-open"></i>
        Smart Library
    </div>

    <div class="sidebar-label">MAIN MENU</div>

    <a href="<?= base_url('admin/dashboard') ?>" class="<?= ($seg2 == 'dashboard' || $seg2 == '') ? 'active' : '' ?>">
        <i class="fas fa-gauge-high"></i> Dashboard
    </a>

    <div class="sidebar-label">LIBRARY MANAGEMENT</div>

    <a href="<?= base_url('admin/books') ?>" class="<?= ($seg2 == 'books') ? 'active' : '' ?>">
        <i class="fas fa-book"></i> Books Management
    </a>

    <a href="<?= base_url('admin/members') ?>" class="<?= ($seg2 == 'members') ? 'active' : '' ?>">
        <i class="fas fa-users"></i> Members
    </a>

    <a href="<?= base_url('admin/bookissues') ?>" class="<?= ($seg2 == 'bookissues' && $seg3 != 'overdue') ? 'active' : '' ?>">
        <i class="fas fa-arrow-right-arrow-left"></i> Issue / Return
    </a>

    <a href="<?= base_url('admin/bookissues/overdue') ?>" class="<?= ($seg2 == 'bookissues' && $seg3 == 'overdue') ? 'active' : '' ?>">
        <i class="fas fa-clock"></i> Overdue Books
    </a>

    <a href="<?= base_url('admin/ebooks') ?>" class="<?= ($seg2 == 'ebooks') ? 'active' : '' ?>">
        <i class="fas fa-file-pdf"></i> eBook Library
    </a>

    <div class="sidebar-label">FINANCIAL & REPORTS</div>

    <a href="<?= base_url('admin/reports/fines') ?>" class="<?= ($seg2 == 'reports' && $seg3 == 'fines') ? 'active' : '' ?>">
        <i class="fas fa-wallet"></i> Fine Management
    </a>

    <a href="<?= base_url('admin/reports') ?>" class="<?= ($seg2 == 'reports' && $seg3 != 'fines') ? 'active' : '' ?>">
        <i class="fas fa-chart-line"></i> Reports & Analytics
    </a>

    <div class="sidebar-label">SYSTEM</div>

    <a href="<?= base_url('admin/settings') ?>" class="<?= ($seg2 == 'settings') ? 'active' : '' ?>">
        <i class="fas fa-gear"></i> Settings
    </a>

    <a href="<?= base_url('admin/login/logout') ?>">
        <i class="fas fa-right-from-bracket"></i> Logout
    </a>

</aside>
