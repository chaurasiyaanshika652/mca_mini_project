<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">
    <?php $this->load->view('admin/layouts/topbar'); ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="page-title mb-1"><?= $book ? 'Edit Book' : 'Add New Book' ?></h2>
                <p class="page-subtitle">Enter title, author, ISBN, category, copies, and rack location.</p>
            </div>
            <a href="<?= base_url('admin/books') ?>" class="btn btn-light border">
                <i class="fas fa-arrow-left me-2"></i>Back to Books
            </a>
        </div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= html_escape($this->session->flashdata('error')) ?></div>
        <?php endif; ?>

        <?= validation_errors('<div class="alert alert-danger py-2 small">', '</div>') ?>

        <div class="panel" style="max-width: 720px; height:auto;">
            <?= form_open_multipart($book ? 'admin/books/edit/' . $book->id : 'admin/books/add') ?>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label small fw-semibold">Book Title *</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Database System Concepts" value="<?= set_value('title', $book ? $book->title : '') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Author *</label>
                        <input type="text" name="author" class="form-control" placeholder="e.g. Abraham Silberschatz" value="<?= set_value('author', $book ? $book->author : '') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">ISBN *</label>
                        <input type="text" name="isbn" class="form-control" placeholder="e.g. 978-0078022159" value="<?= set_value('isbn', $book ? $book->isbn : '') ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-semibold">Category *</label>
                        <input type="text" name="category" class="form-control" placeholder="e.g. Programming, Database" value="<?= set_value('category', $book ? $book->category : '') ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-semibold">Total Copies *</label>
                        <input type="number" name="total_copies" min="1" class="form-control" value="<?= set_value('total_copies', $book ? $book->total_copies : 1) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label small fw-semibold">Rack / Shelf Location</label>
                        <input type="text" name="shelf_location" class="form-control" placeholder="e.g. Rack A-1" value="<?= set_value('shelf_location', $book ? $book->shelf_location : '') ?>">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label small fw-semibold">Book Cover Image (JPG, PNG, WEBP)</label>
                        <input type="file" name="cover_image" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <?php if ($book && !empty($book->cover_image)): ?>
                            <div class="mt-2 d-flex align-items-center gap-2">
                                <img src="<?= base_url('uploads/book_covers/' . $book->cover_image) ?>" alt="Current Cover" style="width:48px;height:62px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;">
                                <small class="text-muted">Current cover image (upload a new file to replace)</small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-2 d-flex gap-2">
                    <button type="submit" class="btn btn-add">
                        <i class="fas fa-save me-2"></i><?= $book ? 'Update Book' : 'Save Book' ?>
                    </button>
                    <a href="<?= base_url('admin/books') ?>" class="btn btn-light border">Cancel</a>
                </div>
            <?= form_close() ?>
        </div>
    </main>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
