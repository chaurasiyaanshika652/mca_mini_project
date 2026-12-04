<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">
    <?php $this->load->view('admin/layouts/topbar'); ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="page-title mb-1"><?= $member ? 'Edit Member' : 'Add New Member' ?></h2>
                <p class="page-subtitle">Enter member name, email, phone, and department.</p>
            </div>
            <a href="<?= base_url('admin/members') ?>" class="btn btn-light border">
                <i class="fas fa-arrow-left me-2"></i>Back to Members
            </a>
        </div>

        <?= validation_errors('<div class="alert alert-danger py-2 small">', '</div>') ?>

        <div class="panel" style="max-width: 720px; height:auto;">
            <?= form_open($member ? 'admin/members/edit/' . $member->id : 'admin/members/add') ?>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-semibold">Member Code *</label>
                        <input type="text" name="member_code" class="form-control" value="<?= set_value('member_code', $member ? $member->member_code : $default_code) ?>" required>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="form-label small fw-semibold">Full Name *</label>
                        <input type="text" name="full_name" class="form-control" placeholder="e.g. Rahul Sharma" value="<?= set_value('full_name', $member ? $member->full_name : '') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Email *</label>
                        <input type="email" name="email" class="form-control" placeholder="e.g. rahul@college.edu" value="<?= set_value('email', $member ? $member->email : '') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Phone *</label>
                        <input type="text" name="phone" class="form-control" placeholder="e.g. 9876543210" value="<?= set_value('phone', $member ? $member->phone : '') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Department *</label>
                        <input type="text" name="department" class="form-control" placeholder="e.g. MCA, BCA, B.Tech" value="<?= set_value('department', $member ? $member->department : '') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <?php $curr = set_value('status', $member ? $member->status : 'active'); ?>
                            <option value="active" <?= ($curr === 'active') ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= ($curr === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="mt-2 d-flex gap-2">
                    <button type="submit" class="btn btn-add">
                        <i class="fas fa-save me-2"></i><?= $member ? 'Update Member' : 'Save Member' ?>
                    </button>
                    <a href="<?= base_url('admin/members') ?>" class="btn btn-light border">Cancel</a>
                </div>
            <?= form_close() ?>
        </div>
    </main>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
