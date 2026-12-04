    <!-- TOP NAVBAR -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light d-lg-none" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <strong><?= isset($page_title) ? html_escape($page_title) : 'Admin Panel' ?></strong>
                <div class="page-subtitle"><?= isset($page_subtitle) ? html_escape($page_subtitle) : 'Smart Library Management System' ?></div>
            </div>
        </div>

        <div class="profile">
            <div class="text-end d-none d-sm-block">
                <div class="fw-bold small">
                    <?= html_escape($this->session->userdata('admin_name') ?? 'Library Admin') ?>
                </div>
                <small class="text-muted">Administrator</small>
            </div>
            <div class="profile-icon">
                <i class="fas fa-user"></i>
            </div>
        </div>
    </div>
