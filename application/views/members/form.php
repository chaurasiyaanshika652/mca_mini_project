<div class="card stat-card" style="max-width: 650px;">
    <div class="card-body">
        <?php echo validation_errors('<div class="alert alert-danger py-2">', '</div>'); ?>

        <?php echo form_open($member ? 'members/edit/' . $member->id : 'members/add'); ?>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Member Code *</label>
                    <input type="text" name="member_code" class="form-control" placeholder="e.g. STU-105" value="<?php echo set_value('member_code', $member ? $member->member_code : ''); ?>" required>
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo set_value('full_name', $member ? $member->full_name : ''); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" value="<?php echo set_value('email', $member ? $member->email : ''); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone *</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo set_value('phone', $member ? $member->phone : ''); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Department / Course *</label>
                    <input type="text" name="department" class="form-control" placeholder="e.g. MCA, BCA" value="<?php echo set_value('department', $member ? $member->department : ''); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <?php $curr_status = set_value('status', $member ? $member->status : 'active'); ?>
                        <option value="active" <?php echo ($curr_status === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($curr_status === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Save Member
                </button>
                <a href="<?php echo site_url('members'); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>
