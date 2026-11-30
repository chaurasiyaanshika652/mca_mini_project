<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small">Total Books</div>
                    <h3 class="mb-0"><?php echo $total_books; ?></h3>
                    <small><?php echo $available_copies; ?> copies available</small>
                </div>
                <i class="bi bi-journal-bookmark fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small">Total Members</div>
                    <h3 class="mb-0"><?php echo $total_members; ?></h3>
                    <small>Registered students</small>
                </div>
                <i class="bi bi-people fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-dark p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small">Issued Books</div>
                    <h3 class="mb-0"><?php echo $issued_books; ?></h3>
                    <small>Currently out</small>
                </div>
                <i class="bi bi-arrow-up-right-circle fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-danger text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small">Overdue Books</div>
                    <h3 class="mb-0"><?php echo $overdue_books; ?></h3>
                    <small>Fines collected: Rs. <?php echo number_format($total_fines, 2); ?></small>
                </div>
                <i class="bi bi-exclamation-triangle fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mb-4">
    <a href="<?php echo site_url('books/add'); ?>" class="btn btn-outline-primary me-2">
        <i class="bi bi-plus-circle me-1"></i> Add Book
    </a>
    <a href="<?php echo site_url('members/add'); ?>" class="btn btn-outline-success me-2">
        <i class="bi bi-person-plus me-1"></i> Add Member
    </a>
    <a href="<?php echo site_url('issues/issue'); ?>" class="btn btn-outline-warning text-dark me-2">
        <i class="bi bi-journal-arrow-up me-1"></i> Issue Book
    </a>
    <a href="<?php echo site_url('issues/fines'); ?>" class="btn btn-outline-danger">
        <i class="bi bi-cash-coin me-1"></i> View Fines
    </a>
</div>

<div class="row g-4">
    <!-- Overdue Books Alert -->
    <div class="col-lg-6">
        <div class="card stat-card">
            <div class="card-header bg-white fw-bold text-danger">
                <i class="bi bi-clock-history me-1"></i> Overdue Books
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Book</th>
                            <th>Member</th>
                            <th>Due Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($overdue_list)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">No overdue books!</td></tr>
                        <?php else: ?>
                            <?php foreach ($overdue_list as $row): ?>
                                <tr>
                                    <td><?php echo html_escape($row->book_title); ?></td>
                                    <td><?php echo html_escape($row->member_name); ?></td>
                                    <td class="text-danger fw-bold"><?php echo $row->due_date; ?></td>
                                    <td>
                                        <a href="<?php echo site_url('issues/return_book/' . $row->id); ?>" class="btn btn-sm btn-success" onclick="return confirm('Return this book?');">Return</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Issue/Return Activity -->
    <div class="col-lg-6">
        <div class="card stat-card">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-list-ul me-1"></i> Recent Issue & Return Activity
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Book</th>
                            <th>Member</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_issues)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">No activity yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recent_issues as $row): ?>
                                <tr>
                                    <td><?php echo html_escape($row->book_title); ?></td>
                                    <td><?php echo html_escape($row->member_name); ?></td>
                                    <td>
                                        <?php if ($row->status === 'returned'): ?>
                                            <span class="badge bg-success">Returned</span>
                                        <?php elseif ($row->due_date < date('Y-m-d')): ?>
                                            <span class="badge bg-danger">Overdue</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Issued</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $row->issue_date; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
