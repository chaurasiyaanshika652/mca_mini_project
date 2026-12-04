<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">
    <?php $this->load->view('admin/layouts/topbar'); ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="page-title mb-1">Upload eBook</h2>
                <p class="page-subtitle">Upload a PDF file and optional cover image.</p>
            </div>
            <a href="<?= base_url('admin/ebooks') ?>" class="btn btn-light border">
                <i class="fas fa-arrow-left me-2"></i>Back to eBooks
            </a>
        </div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= html_escape($this->session->flashdata('error')) ?></div>
        <?php endif; ?>

        <?= validation_errors('<div class="alert alert-danger py-2 small">', '</div>') ?>

        <div class="panel" style="max-width: 680px; height:auto;">
            <?= form_open_multipart('admin/ebooks/add') ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">eBook Title *</label>
                    <input type="text" name="title" class="form-control" value="<?= set_value('title') ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Author *</label>
                        <input type="text" name="author" class="form-control" value="<?= set_value('author') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Category *</label>
                        <input type="text" name="category" class="form-control" placeholder="e.g. Programming, Notes" value="<?= set_value('category') ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Short Description</label>
                    <textarea name="description" rows="2" class="form-control"><?= set_value('description') ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">PDF File * (Max 20MB)</label>
                        <input type="file" name="pdf_file" class="form-control" accept="application/pdf" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Cover Image (Optional)</label>
                        <input type="file" name="cover_image" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="mt-2 d-flex gap-2">
                    <button type="submit" class="btn btn-add">
                        <i class="fas fa-upload me-2"></i>Upload eBook
                    </button>
                    <a href="<?= base_url('admin/ebooks') ?>" class="btn btn-light border">Cancel</a>
                </div>
            <?= form_close() ?>
        </div>
    </main>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
