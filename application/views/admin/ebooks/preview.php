<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">
    <?php $this->load->view('admin/layouts/topbar'); ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h2 class="page-title mb-1"><?= html_escape($ebook->title) ?></h2>
                <p class="page-subtitle">Author: <?= html_escape($ebook->author) ?> | Category: <?= html_escape($ebook->category) ?></p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= base_url('uploads/ebooks/' . $ebook->pdf_file) ?>" download class="btn btn-success">
                    <i class="fas fa-download me-2"></i>Download PDF
                </a>
                <a href="<?= base_url('admin/ebooks') ?>" class="btn btn-light border">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>

        <div class="panel p-2" style="height:auto;">
            <iframe src="<?= base_url('uploads/ebooks/' . $ebook->pdf_file) ?>" width="100%" height="650px" style="border:none;border-radius:8px;"></iframe>
        </div>
    </main>
</div>

<?php $this->load->view('admin/layouts/footer'); ?>
