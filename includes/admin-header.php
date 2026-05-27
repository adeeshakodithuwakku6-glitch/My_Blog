<?php if(!isset($_SESSION)) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Admin' : 'Admin Panel'; ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <nav class="admin-sidebar">
            <div class="sidebar-header">
                <h2>Admin Panel</h2>
            </div>
            <ul class="sidebar-menu">
                <li>
                    <a href="<?php echo SITE_URL; ?>admin/index.php">
                        <i class="fas fa-dashboard"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>admin/posts.php">
                        <i class="fas fa-newspaper"></i> Posts
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>admin/categories.php">
                        <i class="fas fa-folder"></i> Categories
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>admin/comments.php">
                        <i class="fas fa-comments"></i> Comments
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>index.php" target="_blank">
                        <i class="fas fa-eye"></i> View Site
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>admin/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="admin-main">
            <header class="admin-topbar">
                <p>Welcome, <?php echo $_SESSION['username']; ?>!</p>
            </header>