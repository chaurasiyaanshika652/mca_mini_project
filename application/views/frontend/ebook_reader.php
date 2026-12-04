<?php $this->load->view('frontend/layouts/header'); ?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h3><?= html_escape($ebook->title); ?></h3>
            <p class="text-muted mb-0">
                Author: <?= html_escape($ebook->author); ?>
            </p>
        </div>

        <a href="<?= base_url('ebooks'); ?>" class="btn btn-outline-primary">
            Back to eBooks
        </a>

    </div>

    <div style="height: 80vh; border: 1px solid #ddd;">

        <iframe
            src="<?= html_escape($pdf_url); ?>"
            width="100%"
            height="100%"
            style="border:0;">
        </iframe>

    </div>

</div>

<?php $this->load->view('frontend/layouts/footer'); ?>
