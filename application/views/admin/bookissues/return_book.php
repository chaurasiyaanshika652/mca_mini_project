<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">
    <?php $this->load->view('admin/layouts/topbar'); ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="page-title mb-1">Return Book</h2>
                <p class="page-subtitle">Review return details and automatic fine calculation.</p>
            </div>
            <a href="<?= base_url('admin/bookissues') ?>" class="btn btn-light border">
                <i class="fas fa-arrow-left me-2"></i>Back to Issues
            </a>
        </div>

        <div class="panel" style="max-width: 680px; height:auto;">
            <h6 class="panel-title mb-3">Return Details</h6>

            <table class="table table-bordered mb-4">
                <tr>
                    <th width="35%">Book Title</th>
                    <td class="fw-bold"><?= html_escape($issue->book_title) ?></td>
                </tr>
                <tr>
                    <th>Member</th>
                    <td><?= html_escape($issue->member_name) ?> (<code><?= html_escape($issue->member_code) ?></code>)</td>
                </tr>
                <tr>
                    <th>Issue Date</th>
                    <td><?= date('d M Y', strtotime($issue->issue_date)) ?></td>
                </tr>
                <tr>
                    <th>Due Date</th>
                    <td class="<?= $days_late > 0 ? 'text-danger fw-bold' : '' ?>">
                        <?= date('d M Y', strtotime($issue->due_date)) ?>
                    </td>
                </tr>
                <tr>
                    <th>Return Date</th>
                    <td><?= date('d M Y', strtotime($return_date)) ?></td>
                </tr>
                <tr>
                    <th>Overdue Days</th>
                    <td>
                        <?php if ($days_late > 0): ?>
                            <span class="status status-red"><?= $days_late ?> day(s) late</span>
                        <?php else: ?>
                            <span class="status status-green">On Time (0 days)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>Calculated Fine (₹<?= number_format($fine_rate, 2) ?>/day)</th>
                    <td class="fs-5 fw-bold <?= $calc_fine > 0 ? 'text-danger' : 'text-success' ?>">
                        ₹<?= number_format($calc_fine, 2) ?>
                    </td>
                </tr>
            </table>

            <?= form_open('admin/bookissues/return_book/' . $issue->id) ?>
                <input type="hidden" name="return_date" value="<?= html_escape($return_date) ?>">

                <?php if ($calc_fine > 0): ?>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="fine_paid" value="1" id="finePaidCheck" checked>
                        <label class="form-check-label fw-semibold" for="finePaidCheck">
                            Mark fine (₹<?= number_format($calc_fine, 2) ?>) as Paid now
                        </label>
                    </div>
                <?php endif; ?>

                <div class="d-flex gap-2">
                    <button type="submit" name="confirm_return" value="1" class="btn btn-success">
                        <i class="fas fa-check-circle me-2"></i>Confirm Book Return
                    </button>
                    <a href="<?= base_url('admin/bookissues') ?>" class="btn btn-light border">Cancel</a>
                </div>
            <?= form_close() ?>
        </div>
    </main>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
