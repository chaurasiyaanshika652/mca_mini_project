
<?php
$data['page_title'] = 'Digital eBook Library';
$data['active_page'] = 'ebooks';
$this->load->view('frontend/layouts/header', $data);

$search = $this->input->get('search', TRUE);
$selected_category = $this->input->get('category', TRUE);
?>

<!-- PAGE BANNER -->
<section class="page-banner">
    <div class="container">
        <div class="hero-label">DIGITAL KNOWLEDGE COLLECTION</div>
        <h1 class="mt-2">Explore Our eBook Library</h1>
        <p class="text-white-50">
            Discover and read your favourite books online.
        </p>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="<?= base_url() ?>">Home</a>
                </li>
                <li class="breadcrumb-item active">eBooks</li>
            </ol>
        </nav>
    </div>
</section>

<!-- EBOOK COLLECTION -->
<section class="section-space">
    <div class="container">

        <div class="row g-4">

            <!-- FILTER SIDEBAR -->
            <div class="col-lg-3">
                <form method="get" action="<?= base_url('ebooks') ?>">
                    <div class="filter-panel">

                        <h6><i class="fas fa-filter me-2"></i>Filter eBooks</h6>
                        <hr>

                        <label class="fw-bold mb-2">Search Books</label>
                        <input type="text"
                               class="form-control mb-4"
                               name="search"
                               value="<?= html_escape($search ?? '') ?>"
                               placeholder="Book title or author">

                        <label class="fw-bold mb-2">Categories</label>

                        <div class="mb-4">
                            <div class="form-check mb-2">
                                <input class="form-check-input"
                                       type="radio"
                                       name="category"
                                       value=""
                                       id="allCategories"
                                       <?= empty($selected_category) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="allCategories">
                                    All Categories
                                </label>
                            </div>

                            <?php foreach(($categories ?? []) as $category): ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input"
                                       type="radio"
                                       name="category"
                                       value="<?= html_escape($category->category) ?>"
                                       id="cat<?= $category->id ?>"
                                       <?= $selected_category == $category->category ? 'checked' : '' ?>>
                                <label class="form-check-label" for="cat<?= $category->id ?>">
                                    <?= html_escape($category->category) ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <button type="submit" class="btn-library w-100">
                            Apply Filters
                        </button>

                        <a href="<?= base_url('ebooks') ?>"
                           class="btn btn-outline-secondary w-100 mt-2 btn-sm">
                            Clear Filters
                        </a>

                    </div>
                </form>
            </div>

            <!-- EBOOK LIST -->
            <div class="col-lg-9">

                <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                    <div>
                        <h3 class="section-heading mb-1">All eBooks</h3>
                        <p class="results-text mb-0">
                            <?= (int)($total_ebooks ?? 0) ?> digital books available
                        </p>
                    </div>

                    <form method="get" action="<?= base_url('ebooks') ?>">
                        <input type="hidden" name="search"
                               value="<?= html_escape($search ?? '') ?>">
                        <input type="hidden" name="category"
                               value="<?= html_escape($selected_category ?? '') ?>">

                        <select name="sort" class="form-select"
                                onchange="this.form.submit()">
                            <option value="latest"
                                <?= ($sort ?? 'latest') == 'latest' ? 'selected' : '' ?>>
                                Recently Added
                            </option>
                            <option value="title"
                                <?= ($sort ?? '') == 'title' ? 'selected' : '' ?>>
                                Title A-Z
                            </option>
                        </select>
                    </form>
                </div>

                <div class="row g-3">

                    <?php if(!empty($ebooks)): ?>

                        <?php foreach($ebooks as $ebook): ?>

                        <div class="col-md-6 col-xl-4">
                            <div class="ebook-card">

                                <div class="text-center mb-3">
                                    <img
                                        src="<?= !empty($ebook->cover_image)
                                            ? base_url('uploads/ebook_covers/'.$ebook->cover_image)
                                            : 'https://placehold.co/200x280?text=eBook' ?>"
                                        class="ebook-cover"
                                        style="width:125px;height:165px"
                                        alt="<?= html_escape($ebook->title) ?>">
                                </div>

                                <div class="mb-2">
                                    <span class="book-category">
                                        <?= html_escape($ebook->category) ?>
                                    </span>
                                </div>

                                <h6><?= html_escape($ebook->title) ?></h6>

                                <p class="mb-2">
                                    By <?= html_escape($ebook->author) ?>
                                </p>

                                <p class="mb-3">
                                    <?= html_escape(character_limiter(strip_tags($ebook->description ?? ''), 85)) ?>
                                </p>

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <small class="text-muted">
                                        <i class="fas fa-file-pdf text-danger me-1"></i>
                                        PDF Book
                                    </small>

                                    <small class="text-muted">
                                        <i class="fas fa-bookmark me-1"></i>
                                        Digital
                                    </small>
                                </div>

                                <a href="<?= base_url('ebooks/read/'.$ebook->id) ?>"
                                   class="btn-library w-100 text-center">
                                    <i class="fas fa-book-reader me-2"></i>
                                    Read Online
                                </a>

                            </div>
                        </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="col-12">
                            <div class="text-center py-5 bg-light rounded">
                                <i class="fas fa-book-open text-secondary"
                                   style="font-size:55px"></i>
                                <h5 class="mt-3">No eBooks Found</h5>
                                <p class="text-muted">
                                    Try another search or category.
                                </p>
                                <a href="<?= base_url('ebooks') ?>" class="btn-library">
                                    View All eBooks
                                </a>
                            </div>
                        </div>

                    <?php endif; ?>

                </div>

                <!-- PAGINATION -->
                <?php if(!empty($pagination)): ?>
                    <div class="mt-4">
                        <?= $pagination ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<?php $this->load->view('frontend/layouts/footer'); ?>
