<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <nav class="navbar">
            <div class="container">
                <a href="<?php echo SITE_URL; ?>" class="logo"><?php echo SITE_NAME; ?></a>
                <ul class="nav-menu">
                    <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                    <?php
                    // Make sure functions are loaded before using getCategories()
                    $nav_categories = getCategories();
                    while($category = mysqli_fetch_assoc($nav_categories)): ?>
                        <li><a href="<?php echo SITE_URL; ?>category.php?slug=<?php echo $category['slug']; ?>">
                            <?php echo $category['name']; ?>
                        </a></li>
                    <?php endwhile; ?>
                </ul>
                <div class="header-actions">
                    <form action="<?php echo SITE_URL; ?>search.php" method="GET" class="search-form">
                        <input type="text" name="q" placeholder="Search posts..." required>
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>

                    <?php if(isLoggedIn()): ?>
                        <span class="nav-user">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <a href="<?php echo SITE_URL; ?>add-post.php" class="btn btn-sm btn-primary">Add Post</a>
                        <a href="<?php echo SITE_URL; ?>suggest-category.php" class="btn btn-sm btn-secondary">Suggest Category</a>
                        <a href="<?php echo SITE_URL; ?>logout.php" class="btn btn-sm btn-danger">Logout</a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>login.php" class="btn btn-sm btn-secondary">Login</a>
                        <a href="<?php echo SITE_URL; ?>register.php" class="btn btn-sm btn-primary">Register</a>
                    <?php endif; ?>

                    <button id="background-toggle" class="background-toggle" aria-label="Change background">
                        <i class="fas fa-layer-group"></i>
                    </button>
                    <button id="theme-toggle" class="theme-toggle" aria-label="Toggle dark mode">
                        <i class="fas fa-moon"></i>
                        <i class="fas fa-sun"></i>
                    </button>
                </div>
            </div>
        </nav>
    </header>
    <main class="container">