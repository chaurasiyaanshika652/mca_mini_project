
<footer class="site-footer" id="contact">
    <div class="container">
        <div class="row g-4">

            <div class="col-md-4">
                <a href="<?= base_url() ?>" class="library-brand text-white">
                    <span class="brand-icon">
                        <i class="fas fa-book-open"></i>
                    </span>
                    <span>Smart<span class="brand-gold">Library</span></span>
                </a>

                <p class="mt-3">
                    A place where knowledge meets technology.
                    Discover books, explore ideas and grow every day.
                </p>
            </div>

            <div class="col-md-2">
                <h5>Quick Links</h5>
                <a href="<?= base_url() ?>">Home</a>
                <a href="<?= base_url('books') ?>">Books</a>
                <a href="<?= base_url('ebooks') ?>">eBooks</a>
                <a href="<?= base_url('#about') ?>">About Us</a>
            </div>

            <div class="col-md-3">
                <h5>Library Information</h5>
                <a href="#">Library Rules</a>
                <a href="#">Membership</a>
                <a href="#">Reading Facilities</a>
                <a href="#">Help & Support</a>
            </div>

            <div class="col-md-3">
                <h5>Contact Information</h5>
                <p><i class="fas fa-map-marker-alt gold-text me-2"></i>
                    <?= html_escape($library['address'] ?? 'Alambhagh, Lucknow') ?></p>
                <p><i class="fas fa-envelope gold-text me-2"></i>
                    <?= html_escape($library['email'] ?? 'smartlibrary@gmail.com') ?></p>
                <p><i class="fas fa-phone gold-text me-2"></i>
                    <?= html_escape($library['phone'] ?? '+91-9999999999') ?></p>
            </div>

        </div>

        <hr class="border-secondary mt-4">

        <div class="text-center small">
            © <?= date('Y') ?> Smart Library. All Rights Reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
