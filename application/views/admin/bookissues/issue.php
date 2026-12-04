<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">
    <?php $this->load->view('admin/layouts/topbar'); ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="page-title mb-1">Issue Book</h2>
                <p class="page-subtitle">Select member, select available book, and set due date.</p>
            </div>
            <a href="<?= base_url('admin/bookissues') ?>" class="btn btn-light border">
                <i class="fas fa-arrow-left me-2"></i>Back to Issues
            </a>
        </div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= html_escape($this->session->flashdata('error')) ?></div>
        <?php endif; ?>

        <?= validation_errors('<div class="alert alert-danger py-2 small">', '</div>') ?>

        <div class="panel" style="max-width: 650px; height:auto;">
            <?= form_open('admin/bookissues/issue') ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Select Member *</label>
                    <select name="member_id" class="form-select" required>
                        <option value="">-- Choose Active Member --</option>
                        <?php foreach ($members as $m): ?>
                            <option value="<?= $m->id ?>" <?= set_select('member_id', $m->id) ?>>
                                <?= html_escape($m->member_code . ' - ' . $m->full_name . ' (' . $m->department . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Select Book *</label>
                    <select name="book_id" class="form-select" required>
                        <option value="">-- Choose Available Book --</option>
                        <?php foreach ($books as $b): ?>
                            <option value="<?= $b->id ?>" <?= set_select('book_id', $b->id) ?>>
                                <?= html_escape($b->title . ' by ' . $b->author . ' (Available: ' . $b->available_copies . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Issue Date *</label>
                        <input type="date" name="issue_date" class="form-control" value="<?= set_value('issue_date', date('Y-m-d')) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Due Date *</label>
                        <input type="date" name="due_date" class="form-control" value="<?= set_value('due_date', $default_due) ?>" required>
                    </div>
                </div>

                <div class="alert alert-info py-2 small">
                    <i class="fas fa-circle-info me-1"></i>
                    Late Return Fine Rule: <strong>₹<?= number_format($fine_rate, 2) ?> per day</strong> after due date.
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-add">
                        <i class="fas fa-check me-2"></i>Confirm Issue
                    </button>
                    <a href="<?= base_url('admin/bookissues') ?>" class="btn btn-light border">Cancel</a>
                </div>
            <?= form_close() ?>
        </div>
    </main>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
