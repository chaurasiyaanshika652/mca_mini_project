
<?php
$data['page_title'] = 'Home | Smart Library';
$data['active_page'] = 'home';
$this->load->view('frontend/layouts/header', $data);
?>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-label mb-3">WELCOME TO OUR LIBRARY</div>
                <h1>Discover the Joy of <span class="gold-text">Reading</span></h1>

                <p class="mt-3">
                    Explore a world of knowledge with our extensive collection
                    of books and digital resources. Your next favourite book
                    is waiting for you.
                </p>

                <form action="<?= base_url('books') ?>" method="get" class="hero-search">
                    <input type="text" name="search"
                           placeholder="Search by book title, author or ISBN...">
                    <button type="submit">
                        <i class="fas fa-search me-2"></i>Search
                    </button>
                </form>

                <div class="mt-4 small text-white-50">
                    <i class="fas fa-check-circle gold-text me-2"></i>
                    Explore Physical Books
                    <span class="ms-3">
                        <i class="fas fa-check-circle gold-text me-2"></i>
                        Read eBooks Online
                    </span>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-art">
                    <i class="fas fa-book-open-reader"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATISTICS -->
<section class="container stat-wrap">
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="stat-box">
                <i class="fas fa-book"></i>
                <h3><?= number_format($stats['total_books'] ?? 0) ?>+</h3>
                <p>Total Book Copies</p>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-box">
                <i class="fas fa-book-open"></i>
                <h3><?= number_format($stats['available_books'] ?? 0) ?>+</h3>
                <p>Available Copies</p>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-box">
                <i class="fas fa-users"></i>
                <h3><?= number_format($stats['members'] ?? 0) ?>+</h3>
                <p>Library Members</p>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-box">
                <i class="fas fa-file-pdf"></i>
                <h3><?= number_format($stats['ebooks'] ?? 0) ?>+</h3>
                <p>Digital eBooks</p>
            </div>
        </div>
    </div>
</section>

<!-- CATEGORIES -->
<section class="section-space" id="categories">
    <div class="container">
        <div class="text-center mb-5">
            <div class="hero-label">EXPLORE COLLECTION</div>
            <h2 class="section-heading mt-2">Browse by Categories</h2>
            <p class="section-subtitle">Find the perfect book for your interests</p>
        </div>

        <div class="row g-3">
            <?php if(!empty($categories)): ?>
                <?php foreach($categories as $category): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="<?= base_url('books?category='.urlencode($category->name)) ?>">
                        <div class="category-card">
                            <i class="fas <?= html_escape($category->icon ?? 'fa-book') ?>"></i>
                            <h6><?= html_escape($category->name) ?></h6>
                            <small><?= (int)$category->count ?> Books</small>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted">
                    Categories will appear here.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- FEATURED BOOKS -->
<section class="section-space bg-light" id="books">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <div class="hero-label">OUR COLLECTION</div>
                <h2 class="section-heading mt-2">Featured Books</h2>
                <p class="section-subtitle">Discover books from our library</p>
            </div>
            <a href="<?= base_url('books') ?>" class="btn-library">
                View All Books <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php if(!empty($featured_books)): ?>
                <?php foreach($featured_books as $book): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="book-card">
                        <img src="<?= !empty($book->cover_image)
                            ? base_url('uploads/book_covers/'.$book->cover_image)
                            : 'https://placehold.co/300x400?text=Book' ?>"
                            class="book-cover"
                            alt="<?= html_escape($book->title) ?>">

                        <div class="book-info">
                            <span class="book-category">
                                <?= html_escape($book->category) ?>
                            </span>

                            <h6 class="mt-3">
                                <?= html_escape($book->title) ?>
                            </h6>

                            <p>By <?= html_escape($book->author) ?></p>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="stock-available <?= $book->available_copies <= 0 ? 'stock-unavailable' : '' ?>">
                                    <?= $book->available_copies > 0
                                        ? $book->available_copies.' Available'
                                        : 'Out of Stock' ?>
                                </span>
                                <small class="text-muted">
                                    Total: <?= (int)$book->total_copies ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted">
                    No books available currently.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- EBOOK SECTION -->
<section class="section-space ebook-section" id="ebooks">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <div class="hero-label">DIGITAL READING</div>
                <h2 class="section-heading mt-2">Explore Our eBook Library</h2>
                <p class="section-subtitle">
                    Read digital books anytime, anywhere.
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="<?= base_url('ebooks') ?>" class="btn-library">
                    Explore All eBooks <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

        <div class="row g-3">
            <?php if(!empty($ebooks)): ?>
                <?php foreach($ebooks as $ebook): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="ebook-card">
                        <div class="d-flex gap-3">
                            <img src="<?= !empty($ebook->cover_image)
                                ? base_url('uploads/covers/'.$ebook->cover_image)
                                : 'https://placehold.co/200x280?text=eBook' ?>"
                                class="ebook-cover"
                                alt="<?= html_escape($ebook->title) ?>">

                            <div class="flex-grow-1">
                                <span class="book-category">PDF eBook</span>
                                <h6 class="mt-3">
                                    <?= html_escape($ebook->title) ?>
                                </h6>
                                <p><?= html_escape($ebook->author) ?></p>
                                <a href="<?= base_url('ebooks/read/'.$ebook->id) ?>"
                                   class="btn-library">
                                    <i class="fas fa-book-reader me-1"></i> Read Online
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted">
                    eBooks will be available soon.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ABOUT LIBRARY -->
<section class="section-space" id="about">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <div class="about-panel">
                    <div class="hero-label">ABOUT OUR LIBRARY</div>
                    <h3 class="mt-3">A Place Where Knowledge Comes Alive</h3>
                    <p class="section-subtitle mt-3">
                        <?= html_escape($library['description'] ?? 'Discover books, explore knowledge and grow with our library.') ?>
                    </p>

                    <div class="about-feature">
                        <i class="fas fa-book-open"></i>
                        <div>
                            <strong>Wide Book Collection</strong>
                            <p class="section-subtitle mb-0">Books across different subjects and categories.</p>
                        </div>
                    </div>

                    <div class="about-feature">
                        <i class="fas fa-laptop"></i>
                        <div>
                            <strong>Digital Reading</strong>
                            <p class="section-subtitle mb-0">Access digital books online with ease.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-label">GET IN TOUCH</div>
                <h2 class="section-heading mt-2">Visit Our Library</h2>

                <p class="section-subtitle mt-4">
                    <i class="fas fa-map-marker-alt gold-text me-2"></i>
                    <?= html_escape($library['address'] ?? 'Alambhagh, Lucknow') ?>
                </p>

                <p class="section-subtitle">
                    <i class="fas fa-clock gold-text me-2"></i>
                    <?= html_escape($library['opening_time'] ?? '9:00 AM') ?>
                    - <?= html_escape($library['closing_time'] ?? '') ?>
                </p>

                <p class="section-subtitle">
                    <i class="fas fa-envelope gold-text me-2"></i>
                    <?= html_escape($library['email'] ?? 'smartlibrary@gmail.com') ?>
                </p>

                <p class="section-subtitle">
                    <i class="fas fa-phone gold-text me-2"></i>
                    <?= html_escape($library['phone'] ?? '+91-9999999999') ?>
                </p>
            </div>
        </div>
    </div>
</section>

<?php $this->load->view('frontend/layouts/footer'); ?>
