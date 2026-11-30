<div class="card stat-card" style="max-width: 600px;">
    <div class="card-body">
        <?php echo validation_errors('<div class="alert alert-danger py-2">', '</div>'); ?>

        <?php echo form_open('issues/issue'); ?>
            <div class="mb-3">
                <label class="form-label">Select Member *</label>
                <select name="member_id" class="form-select" required>
                    <option value="">-- Choose Active Member --</option>
                    <?php foreach ($members as $m): ?>
                        <option value="<?php echo $m->id; ?>" <?php echo set_select('member_id', $m->id); ?>>
                            <?php echo html_escape($m->member_code . ' - ' . $m->full_name . ' (' . $m->department . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Select Available Book *</label>
                <select name="book_id" class="form-select" required>
                    <option value="">-- Choose Available Book --</option>
                    <?php foreach ($books as $b): ?>
                        <option value="<?php echo $b->id; ?>" <?php echo set_select('book_id', $b->id); ?>>
                            <?php echo html_escape($b->title . ' by ' . $b->author . ' (Available: ' . $b->available_copies . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Issue Date *</label>
                    <input type="date" name="issue_date" class="form-control" value="<?php echo set_value('issue_date', date('Y-m-d')); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Due Date *</label>
                    <input type="date" name="due_date" class="form-control" value="<?php echo set_value('due_date', date('Y-m-d', strtotime('+7 days'))); ?>" required>
                </div>
            </div>

            <div class="alert alert-info py-2 small">
                <i class="bi bi-info-circle me-1"></i> Library Fine Rule: <strong>Rs. 10 per day</strong> will be charged if returned after the due date.
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check2-circle me-1"></i> Issue Book
            </button>
            <a href="<?php echo site_url('issues'); ?>" class="btn btn-secondary">Cancel</a>
        <?php echo form_close(); ?>
    </div>
</div>
