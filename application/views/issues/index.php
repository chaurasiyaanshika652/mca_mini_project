<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="btn-group" role="group">
        <a href="<?php echo site_url('issues?filter=all'); ?>" class="btn btn-outline-primary <?php echo ($filter === 'all') ? 'active' : ''; ?>">All</a>
        <a href="<?php echo site_url('issues?filter=issued'); ?>" class="btn btn-outline-primary <?php echo ($filter === 'issued') ? 'active' : ''; ?>">Currently Issued</a>
        <a href="<?php echo site_url('issues?filter=overdue'); ?>" class="btn btn-outline-danger <?php echo ($filter === 'overdue') ? 'active' : ''; ?>">Overdue</a>
        <a href="<?php echo site_url('issues?filter=returned'); ?>" class="btn btn-outline-success <?php echo ($filter === 'returned') ? 'active' : ''; ?>">Returned</a>
    </div>

    <a href="<?php echo site_url('issues/issue'); ?>" class="btn btn-primary">
        <i class="bi bi-journal-arrow-up me-1"></i> Issue New Book
    </a>
</div>

<div class="card stat-card">
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Book Title</th>
                    <th>Member</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <th>Fine</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($issues)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No records found.</td></tr>
                <?php else: ?>
                    <?php $i = 1; foreach ($issues as $row): ?>
                        <?php
                            $is_overdue = ($row->status === 'issued' && $row->due_date < date('Y-m-d'));
                            $est_fine = $is_overdue ? $this->Issue_model->calculate_fine($row->due_date) : $row->fine_amount;
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td class="fw-semibold"><?php echo html_escape($row->book_title); ?></td>
                            <td>
                                <?php echo html_escape($row->member_name); ?>
                                <small class="text-muted d-block"><?php echo html_escape($row->member_code); ?></small>
                            </td>
                            <td><?php echo $row->issue_date; ?></td>
                            <td class="<?php echo $is_overdue ? 'text-danger fw-bold' : ''; ?>"><?php echo $row->due_date; ?></td>
                            <td><?php echo $row->return_date ? $row->return_date : '-'; ?></td>
                            <td>
                                <?php if ($row->status === 'returned'): ?>
                                    <span class="badge bg-success">Returned</span>
                                <?php elseif ($is_overdue): ?>
                                    <span class="badge bg-danger">Overdue</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Issued</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($est_fine > 0): ?>
                                    <span class="text-danger fw-bold">Rs. <?php echo number_format($est_fine, 2); ?></span>
                                <?php else: ?>
                                    Rs. 0.00
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row->status === 'issued'): ?>
                                    <a href="<?php echo site_url('issues/return_book/' . $row->id); ?>" class="btn btn-sm btn-success" onclick="return confirm('Mark this book as returned?');">
                                        <i class="bi bi-check-circle me-1"></i> Return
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
