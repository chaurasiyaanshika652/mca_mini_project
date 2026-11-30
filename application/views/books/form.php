<div class="card stat-card" style="max-width: 650px;">
    <div class="card-body">
        <?php echo validation_errors('<div class="alert alert-danger py-2">', '</div>'); ?>

        <?php echo form_open($book ? 'books/edit/' . $book->id : 'books/add'); ?>
            <div class="mb-3">
                <label class="form-label">Book Title *</label>
                <input type="text" name="title" class="form-control" value="<?php echo set_value('title', $book ? $book->title : ''); ?>" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Author *</label>
                    <input type="text" name="author" class="form-control" value="<?php echo set_value('author', $book ? $book->author : ''); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category *</label>
                    <input type="text" name="category" class="form-control" placeholder="e.g. Programming, Database" value="<?php echo set_value('category', $book ? $book->category : ''); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">ISBN *</label>
                    <input type="text" name="isbn" class="form-control" value="<?php echo set_value('isbn', $book ? $book->isbn : ''); ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Total Copies *</label>
                    <input type="number" name="total_copies" min="1" class="form-control" value="<?php echo set_value('total_copies', $book ? $book->total_copies : 1); ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Shelf Location</label>
                    <input type="text" name="shelf_location" class="form-control" placeholder="Rack A-1" value="<?php echo set_value('shelf_location', $book ? $book->shelf_location : ''); ?>">
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Save Book
                </button>
                <a href="<?php echo site_url('books'); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>
