<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">
    <?php $this->load->view('admin/layouts/topbar'); ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h2 class="page-title mb-1">eBook Library</h2>
                <p class="page-subtitle">Browse, upload, and preview digital PDF books.</p>
            </div>
            <a href="<?= base_url('admin/ebooks/add') ?>" class="btn btn-add">
                <i class="fas fa-upload me-2"></i>Upload eBook
            </a>
        </div>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= html_escape($this->session->flashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- SEARCH -->
        <div class="panel mb-4" style="height:auto;">
            <form method="get" action="<?= base_url('admin/ebooks') ?>" class="row g-2 align-items-center">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Search eBooks by title, author, or category..." value="<?= html_escape($search) ?>">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-add"><i class="fas fa-search me-1"></i>Search</button>
                    <?php if (!empty($search)): ?>
                        <a href="<?= base_url('admin/ebooks') ?>" class="btn btn-light border">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- EBOOK LISTING -->
        <?php if (empty($ebooks)): ?>
            <div class="panel text-center py-5 text-muted" style="height:auto;">
                <i class="fas fa-file-pdf fs-1 mb-3 text-secondary"></i>
                <p class="mb-2">No eBooks uploaded yet.</p>
                <a href="<?= base_url('admin/ebooks/add') ?>" class="btn btn-sm btn-add">Upload First eBook</a>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($ebooks as $ebook): ?>
                    <div class="col-md-6 col-xl-4">
                        <div class="panel d-flex flex-column justify-content-between">
                            <div class="d-flex gap-3 mb-3">
                                <?php if (!empty($ebook->cover_image)): ?>
                                    <img src="<?= base_url('uploads/covers/' . $ebook->cover_image) ?>" alt="Cover" style="width:72px;height:96px;object-fit:cover;border-radius:6px;border:1px solid #edf0f5;">
                                <?php else: ?>
                                    <div style="width:72px;height:96px;border-radius:6px;background:#e9f1fb;color:#245184;display:grid;place-items:center;font-size:26px;flex-shrink:0;">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <span class="badge bg-light text-dark border mb-1"><?= html_escape($ebook->category) ?></span>
                                    <h6 class="fw-bold mb-1"><?= html_escape($ebook->title) ?></h6>
                                    <div class="small text-muted mb-1">by <?= html_escape($ebook->author) ?></div>
                                    <div class="small text-muted"><?= html_escape(substr((string)$ebook->description, 0, 70)) ?></div>
                                </div>
                            </div>
                            <div class="d-flex gap-2 pt-2 border-top">
                                <a href="<?= base_url('admin/ebooks/preview/' . $ebook->id) ?>" class="btn btn-sm btn-add flex-grow-1">
                                    <i class="fas fa-eye me-1"></i>Preview PDF
                                </a>
                                <a href="<?= base_url('uploads/ebooks/' . $ebook->pdf_file) ?>" download class="btn btn-sm btn-outline-success" title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                                <a href="<?= base_url('admin/ebooks/delete/' . $ebook->id) ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Delete this eBook?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
