<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="get" action="<?php echo site_url('members'); ?>" class="d-flex" style="max-width: 400px; width: 100%;">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by code, name, email, dept..." value="<?php echo html_escape($keyword); ?>">
        <button type="submit" class="btn btn-primary me-1"><i class="bi bi-search"></i></button>
        <?php if (!empty($keyword)): ?>
            <a href="<?php echo site_url('members'); ?>" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <a href="<?php echo site_url('members/add'); ?>" class="btn btn-success">
        <i class="bi bi-person-plus me-1"></i> Register Member
    </a>
</div>

<div class="card stat-card">
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($members)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No members found.</td></tr>
                <?php else: ?>
                    <?php foreach ($members as $member): ?>
                        <tr>
                            <td><code><?php echo html_escape($member->member_code); ?></code></td>
                            <td class="fw-semibold"><?php echo html_escape($member->full_name); ?></td>
                            <td><?php echo html_escape($member->email); ?></td>
                            <td><?php echo html_escape($member->phone); ?></td>
                            <td><?php echo html_escape($member->department); ?></td>
                            <td>
                                <?php if ($member->status === 'active'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo site_url('members/edit/' . $member->id); ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?php echo site_url('members/delete/' . $member->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this member?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
