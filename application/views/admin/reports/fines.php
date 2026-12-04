<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">
    <?php $this->load->view('admin/layouts/topbar'); ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h2 class="page-title mb-1">Fine Management</h2>
                <p class="page-subtitle">Overdue fine rate: ₹<?= number_format($fine_rate, 2) ?> per day</p>
            </div>
            <div class="btn-group">
                <a href="<?= base_url('admin/reports/fines?payment=all') ?>" class="btn btn-sm <?= ($payment_filter === 'all') ? 'btn-dark' : 'btn-light border' ?>">All</a>
                <a href="<?= base_url('admin/reports/fines?payment=unpaid') ?>" class="btn btn-sm <?= ($payment_filter === 'unpaid') ? 'btn-danger' : 'btn-light border' ?>">Pending / Unpaid</a>
                <a href="<?= base_url('admin/reports/fines?payment=paid') ?>" class="btn btn-sm <?= ($payment_filter === 'paid') ? 'btn-success' : 'btn-light border' ?>">Paid</a>
            </div>
        </div>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= html_escape($this->session->flashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="stat-card">
                    <p>Total Fines Collected</p>
                    <h3 class="text-success">₹<?= number_format($collected, 2) ?></h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <p>Pending / Unpaid Fines</p>
                    <h3 class="text-danger">₹<?= number_format($pending, 2) ?></h3>
                </div>
            </div>
        </div>

        <div class="panel" style="height:auto;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>BOOK TITLE</th>
                            <th>MEMBER</th>
                            <th>DUE DATE</th>
                            <th>RETURN DATE</th>
                            <th>FINE AMOUNT</th>
                            <th>PAYMENT STATUS</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($fine_records)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">No fine records found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($fine_records as $row): ?>
                                <?php $is_pending_return = ($row->status === 'issued'); ?>
                                <tr>
                                    <td class="fw-bold"><?= html_escape($row->book_title) ?></td>
                                    <td>
                                        <div><?= html_escape($row->member_name) ?></div>
                                        <small class="text-muted"><?= html_escape($row->member_code) ?></small>
                                    </td>
                                    <td class="text-danger"><?= date('d M Y', strtotime($row->due_date)) ?></td>
                                    <td>
                                        <?= $row->return_date ? date('d M Y', strtotime($row->return_date)) : '<span class="status status-yellow">Not Returned</span>' ?>
                                    </td>
                                    <td class="fw-bold text-danger">₹<?= number_format($row->display_fine, 2) ?></td>
                                    <td>
                                        <?php if ($is_pending_return): ?>
                                            <span class="status status-yellow">Pending Return</span>
                                        <?php elseif ($row->fine_paid): ?>
                                            <span class="status status-green">Paid</span>
                                        <?php else: ?>
                                            <span class="status status-red">Unpaid</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($is_pending_return): ?>
                                            <a href="<?= base_url('admin/bookissues/return_book/' . $row->id) ?>" class="btn btn-sm btn-success">Return Book</a>
                                        <?php elseif (!$row->fine_paid): ?>
                                            <a href="<?= base_url('admin/reports/pay_fine/' . $row->id) ?>" class="btn btn-sm btn-add" onclick="return confirm('Mark fine as paid?');">Mark Paid</a>
                                        <?php else: ?>
                                            <span class="text-success small"><i class="fas fa-check-double me-1"></i>Cleared</span>
                                        <?php endif; ?>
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
