<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">
    <?php $this->load->view('admin/layouts/topbar'); ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="page-title mb-1">Library Settings</h2>
                <p class="page-subtitle">Manage fine rules and default issue duration.</p>
            </div>
        </div>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= html_escape($this->session->flashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

        <div class="panel" style="max-width: 620px;">
            <h6 class="panel-title mb-3">General &amp; Fine Rules</h6>
            <?= form_open('admin/settings') ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Library Name</label>
                    <input type="text" name="library_name" class="form-control" value="<?= set_value('library_name', $settings->library_name) ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Fine Per Overdue Day (₹)</label>
                        <input type="number" step="0.01" min="0" name="fine_per_day" class="form-control" value="<?= set_value('fine_per_day', $settings->fine_per_day) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Default Issue Duration (Days)</label>
                        <input type="number" min="1" name="default_issue_days" class="form-control" value="<?= set_value('default_issue_days', $settings->default_issue_days) ?>" required>
                    </div>
                </div>
                <button type="submit" name="save_settings" value="1" class="btn btn-add">
                    <i class="fas fa-save me-2"></i>Save Settings
                </button>
            <?= form_close() ?>
        </div>
    </main>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
