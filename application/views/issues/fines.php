<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card stat-card p-3 border-start border-4 border-primary">
            <div class="text-muted small">Library Fine Rule</div>
            <h5 class="mb-0">Rs. <?php echo $fine_per_day; ?>.00 per overdue day</h5>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card p-3 border-start border-4 border-success">
            <div class="text-muted small">Total Fines Collected</div>
            <h5 class="mb-0 text-success">Rs. <?php echo number_format($total_fines, 2); ?></h5>
        </div>
    </div>
</div>

<div class="card stat-card">
    <div class="card-header bg-white fw-bold">
        Overdue &amp; Fine Records
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Book Title</th>
                    <th>Member</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Fine Amount</th>
                    <th>Payment Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($fine_records)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No fine or overdue records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($fine_records as $row): ?>
                        <?php
                            $is_pending_return = ($row->status === 'issued');
                            $fine = $is_pending_return ? $this->Issue_model->calculate_fine($row->due_date) : $row->fine_amount;
                        ?>
                        <tr>
                            <td class="fw-semibold"><?php echo html_escape($row->book_title); ?></td>
                            <td>
                                <?php echo html_escape($row->member_name); ?>
                                <small class="text-muted d-block"><?php echo html_escape($row->member_code); ?></small>
                            </td>
                            <td class="text-danger"><?php echo $row->due_date; ?></td>
                            <td><?php echo $row->return_date ? $row->return_date : '<span class="badge bg-warning text-dark">Not Returned</span>'; ?></td>
                            <td class="fw-bold text-danger">Rs. <?php echo number_format($fine, 2); ?></td>
                            <td>
                                <?php if ($is_pending_return): ?>
                                    <span class="badge bg-secondary">Pending Return</span>
                                <?php elseif ($row->fine_paid): ?>
                                    <span class="badge bg-success">Paid</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Unpaid</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($is_pending_return): ?>
                                    <a href="<?php echo site_url('issues/return_book/' . $row->id); ?>" class="btn btn-sm btn-success">Return Book</a>
                                <?php elseif (!$row->fine_paid): ?>
                                    <a href="<?php echo site_url('issues/pay_fine/' . $row->id); ?>" class="btn btn-sm btn-primary" onclick="return confirm('Mark fine as paid?');">Mark Paid</a>
                                <?php else: ?>
                                    <span class="text-success small"><i class="bi bi-check-all"></i> Cleared</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
