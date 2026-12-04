<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">
    <?php $this->load->view('admin/layouts/topbar'); ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h2 class="page-title mb-1">Library Members</h2>
                <p class="page-subtitle">View member list, department, and active status.</p>
            </div>
            <a href="<?= base_url('admin/members/add') ?>" class="btn btn-add">
                <i class="fas fa-user-plus me-2"></i>Add New Member
            </a>
        </div>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= html_escape($this->session->flashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- SEARCH & FILTERS -->
        <div class="panel mb-4" style="height:auto;">
            <form method="get" action="<?= base_url('admin/members') ?>" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Search Member</label>
                    <input type="text" name="search" class="form-control" placeholder="Name, code, email, or phone..." value="<?= html_escape($search) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Department</label>
                    <select name="department" class="form-select">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= html_escape($dept->department) ?>" <?= ($department === $dept->department) ? 'selected' : '' ?>>
                                <?= html_escape($dept->department) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" <?= ($status === 'active') ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= ($status === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-add w-100"><i class="fas fa-filter me-1"></i>Filter</button>
                    <?php if (!empty($search) || !empty($department) || !empty($status)): ?>
                        <a href="<?= base_url('admin/members') ?>" class="btn btn-light border">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- MEMBER LIST -->
        <div class="panel" style="height:auto;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>CODE</th>
                            <th>NAME</th>
                            <th>EMAIL</th>
                            <th>PHONE</th>
                            <th>DEPARTMENT</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($members)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No members found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($members as $member): ?>
                                <tr>
                                    <td><code><?= html_escape($member->member_code) ?></code></td>
                                    <td class="fw-bold"><?= html_escape($member->full_name) ?></td>
                                    <td><?= html_escape($member->email) ?></td>
                                    <td><?= html_escape($member->phone) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= html_escape($member->department) ?></span></td>
                                    <td>
                                        <?php if ($member->status === 'active'): ?>
                                            <span class="status status-green">Active</span>
                                        <?php else: ?>
                                            <span class="status status-red">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('admin/members/edit/' . $member->id) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <a href="<?= base_url('admin/members/delete/' . $member->id) ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Delete this member?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
