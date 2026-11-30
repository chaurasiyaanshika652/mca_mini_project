<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="get" action="<?php echo site_url('books'); ?>" class="d-flex" style="max-width: 420px; width: 100%;">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by title, author, category, ISBN..." value="<?php echo html_escape($keyword); ?>">
        <button type="submit" class="btn btn-primary me-1"><i class="bi bi-search"></i></button>
        <?php if (!empty($keyword)): ?>
            <a href="<?php echo site_url('books'); ?>" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <a href="<?php echo site_url('books/add'); ?>" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> Add New Book
    </a>
</div>

<div class="card stat-card">
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>ISBN</th>
                    <th>Shelf</th>
                    <th>Availability</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($books)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No books found.</td></tr>
                <?php else: ?>
                    <?php $i = 1; foreach ($books as $book): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td class="fw-semibold"><?php echo html_escape($book->title); ?></td>
                            <td><?php echo html_escape($book->author); ?></td>
                            <td><span class="badge bg-info text-dark"><?php echo html_escape($book->category); ?></span></td>
                            <td><code><?php echo html_escape($book->isbn); ?></code></td>
                            <td><?php echo html_escape($book->shelf_location); ?></td>
                            <td>
                                <?php if ($book->available_copies > 0): ?>
                                    <span class="badge bg-success">Available (<?php echo $book->available_copies . '/' . $book->total_copies; ?>)</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Issued / Out of Stock (0/<?php echo $book->total_copies; ?>)</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo site_url('books/edit/' . $book->id); ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?php echo site_url('books/delete/' . $book->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this book?');">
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
