<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">
    <?php $this->load->view('admin/layouts/topbar'); ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h2 class="page-title mb-1">Reports &amp; Analytics</h2>
                <p class="page-subtitle">Filter issue/return and fine records by date range.</p>
            </div>
            <button onclick="window.print()" class="btn btn-light border">
                <i class="fas fa-print me-2"></i>Print Report
            </button>
        </div>

        <!-- DATE FILTERS -->
        <div class="panel mb-4" style="height:auto;">
            <form method="get" action="<?= base_url('admin/reports') ?>" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">From Date</label>
                    <input type="date" name="from_date" class="form-control" value="<?= html_escape($from_date) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">To Date</label>
                    <input type="date" name="to_date" class="form-control" value="<?= html_escape($to_date) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="all" <?= ($status === 'all') ? 'selected' : '' ?>>All</option>
                        <option value="issued" <?= ($status === 'issued') ? 'selected' : '' ?>>Currently Issued</option>
                        <option value="overdue" <?= ($status === 'overdue') ? 'selected' : '' ?>>Overdue</option>
                        <option value="returned" <?= ($status === 'returned') ? 'selected' : '' ?>>Returned</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-add w-100"><i class="fas fa-filter me-1"></i>Generate Report</button>
                </div>
            </form>
        </div>

        <!-- SUMMARY CARDS -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <p>Records Found</p>
                    <h3><?= (int)$total_issued ?></h3>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <p>Returned</p>
                    <h3 class="text-success"><?= (int)$total_returned ?></h3>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <p>Overdue</p>
                    <h3 class="text-danger"><?= (int)$total_overdue ?></h3>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <p>Recorded Fines</p>
                    <h3>₹<?= number_format($total_fines, 2) ?></h3>
                </div>
            </div>
        </div>

        <!-- REPORT TABLE -->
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($records)): ?>
                            <tr><td colspan="8" class="text-center text-muted py-4">No records in selected date range.</td></tr>
                        <?php else: ?>
                            <?php $i = 1; foreach ($records as $row): ?>
                                <?php $is_overdue = ($row->status === 'issued' && $row->due_date < date('Y-m-d')); ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td class="fw-bold"><?= html_escape($row->book_title) ?></td>
                                    <td><?= html_escape($row->member_name) ?> (<?= html_escape($row->member_code) ?>)</td>
                                    <td><?= date('d M Y', strtotime($row->issue_date)) ?></td>
                                    <td><?= date('d M Y', strtotime($row->due_date)) ?></td>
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
                                    <td>₹<?= number_format($row->fine_amount, 2) ?></td>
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
