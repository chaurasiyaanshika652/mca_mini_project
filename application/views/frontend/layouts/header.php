
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($page_title) ? html_escape($page_title) : 'Smart Library' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/frontend/css/style.css') ?>">
</head>
<body>

<header class="site-header">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand library-brand" href="<?= base_url() ?>">
                <span class="brand-icon"><i class="fas fa-book-open"></i></span>
                <span>Smart<span class="brand-gold">Library</span></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <i class="fas fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_page ?? '') == 'home' ? 'active' : '' ?>" href="<?= base_url() ?>">Home</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('books') ?>">Books Collection</a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_page ?? '') == 'ebooks' ? 'active' : '' ?>" href="<?= base_url('ebooks') ?>">eBooks</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('#about') ?>">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('#contact') ?>">Contact</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="<?= base_url('login') ?>" class="btn btn-login">
                        <i class="far fa-user me-2"></i>Login
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>
