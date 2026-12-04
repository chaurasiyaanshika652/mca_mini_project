<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">
    <?php $this->load->view('admin/layouts/topbar'); ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h2 class="page-title mb-1">Books Catalogue</h2>
                <p class="page-subtitle">Search, filter by category/stock, and manage books.</p>
            </div>
            <a href="<?= base_url('admin/books/add') ?>" class="btn btn-add">
                <i class="fas fa-plus me-2"></i>Add New Book
            </a>
        </div>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= html_escape($this->session->flashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= html_escape($this->session->flashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- SEARCH & FILTERS -->
        <div class="panel mb-4" style="height:auto;">
            <form method="get" action="<?= base_url('admin/books') ?>" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Search Book</label>
                    <input type="text" name="search" class="form-control" placeholder="Title, author, ISBN, or category..." value="<?= html_escape($search) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Category</label>
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= html_escape($cat->category) ?>" <?= ($category === $cat->category) ? 'selected' : '' ?>>
                                <?= html_escape($cat->category) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Stock Status</label>
                    <select name="stock" class="form-select">
                        <option value="">All Stock</option>
                        <option value="available" <?= ($stock === 'available') ? 'selected' : '' ?>>Available</option>
                        <option value="out" <?= ($stock === 'out') ? 'selected' : '' ?>>Out of Stock</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-add w-100"><i class="fas fa-filter me-1"></i>Filter</button>
                    <?php if (!empty($search) || !empty($category) || !empty($stock)): ?>
                        <a href="<?= base_url('admin/books') ?>" class="btn btn-light border">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- BOOK LISTING -->
        <div class="panel" style="height:auto;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>TITLE &amp; AUTHOR</th>
                            <th>ISBN</th>
                            <th>CATEGORY</th>
                            <th>RACK</th>
                            <th>STOCK</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($books)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No books found matching your criteria.</td>
                            </tr>
                        <?php else: ?>
                            <?php $i = 1; foreach ($books as $book): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?= !empty($book->cover_image) ? base_url('uploads/book_covers/' . $book->cover_image) : 'https://placehold.co/70x88?text=Book' ?>" class="book-mini" alt="Cover">
                                            <div>
                                                <div class="fw-bold"><?= html_escape($book->title) ?></div>
                                                <small class="text-muted"><?= html_escape($book->author) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code><?= html_escape($book->isbn) ?></code></td>
                                    <td><span class="badge bg-light text-dark border"><?= html_escape($book->category) ?></span></td>
                                    <td><?= html_escape($book->shelf_location ?: '-') ?></td>
                                    <td>
                                        <?php if ($book->available_copies > 0): ?>
                                            <span class="status status-green">
                                                Available (<?= (int)$book->available_copies ?>/<?= (int)$book->total_copies ?>)
                                            </span>
                                        <?php else: ?>
                                            <span class="status status-red">
                                                Out of Stock (0/<?= (int)$book->total_copies ?>)
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('admin/books/edit/' . $book->id) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <a href="<?= base_url('admin/books/delete/' . $book->id) ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Delete this book?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
