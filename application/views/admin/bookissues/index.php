<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">
    <?php $this->load->view('admin/layouts/topbar'); ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h2 class="page-title mb-1"><?= html_escape($page_title) ?></h2>
                <p class="page-subtitle"><?= html_escape($page_subtitle) ?></p>
            </div>
            <a href="<?= base_url('admin/bookissues/issue') ?>" class="btn btn-add">
                <i class="fas fa-plus me-2"></i>Issue Book
            </a>
        </div>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= html_escape($this->session->flashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= html_escape($this->session->flashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- FILTER TABS -->
        <div class="mb-3 btn-group">
            <a href="<?= base_url('admin/bookissues?filter=all') ?>" class="btn btn-sm <?= ($filter === 'all') ? 'btn-dark' : 'btn-light border' ?>">All</a>
            <a href="<?= base_url('admin/bookissues?filter=issued') ?>" class="btn btn-sm <?= ($filter === 'issued') ? 'btn-dark' : 'btn-light border' ?>">Currently Issued</a>
            <a href="<?= base_url('admin/bookissues?filter=overdue') ?>" class="btn btn-sm <?= ($filter === 'overdue') ? 'btn-danger' : 'btn-light border' ?>">Overdue</a>
            <a href="<?= base_url('admin/bookissues?filter=returned') ?>" class="btn btn-sm <?= ($filter === 'returned') ? 'btn-success' : 'btn-light border' ?>">Returned</a>
        </div>

        <div class="panel" style="height:auto;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>BOOK TITLE</th>
                            <th>MEMBER</th>
                            <th>ISSUE DATE</th>
                            <th>DUE DATE</th>
                            <th>RETURN DATE</th>
                            <th>STATUS</th>
                            <th>FINE</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($issues)): ?>
                            <tr><td colspan="9" class="text-center text-muted py-4">No records found.</td></tr>
                        <?php else: ?>
                            <?php $i = 1; foreach ($issues as $row): ?>
                                <?php
                                    $is_overdue = ($row->status === 'issued' && $row->due_date < date('Y-m-d'));
                                    $days_late  = $is_overdue ? (int) floor((strtotime(date('Y-m-d')) - strtotime($row->due_date)) / 86400) : 0;
                                    $fine_amt   = $is_overdue ? ($days_late * $fine_rate) : (float) $row->fine_amount;
                                ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td class="fw-bold"><?= html_escape($row->book_title) ?></td>
                                    <td>
                                        <div><?= html_escape($row->member_name) ?></div>
                                        <small class="text-muted"><?= html_escape($row->member_code) ?></small>
                                    </td>
                                    <td><?= date('d M Y', strtotime($row->issue_date)) ?></td>
                                    <td class="<?= $is_overdue ? 'text-danger fw-bold' : '' ?>">
                                        <?= date('d M Y', strtotime($row->due_date)) ?>
                                    </td>
                                    <td><?= $row->return_date ? date('d M Y', strtotime($row->return_date)) : '-' ?></td>
                                    <td>
                                        <?php if ($row->status === 'returned'): ?>
                                            <span class="status status-green">Returned</span>
                                        <?php elseif ($is_overdue): ?>
                                            <span class="status status-red">Overdue</span>
                                        <?php else: ?>
                                            <span class="status status-yellow">Issued</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="<?= $fine_amt > 0 ? 'text-danger fw-bold' : '' ?>">
                                        ₹<?= number_format($fine_amt, 2) ?>
                                    </td>
                                    <td>
                                        <?php if ($row->status === 'issued'): ?>
                                            <a href="<?= base_url('admin/bookissues/return_book/' . $row->id) ?>" class="btn btn-sm btn-success">
                                                <i class="fas fa-rotate-left me-1"></i>Return
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">Completed</span>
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
