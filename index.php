<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Home';
$recent_posts = getRecentPosts(10);
?>

<?php include 'includes/header.php'; ?>

<section class="hero-section">
    <div class="hero-content glass-card">
        <span class="hero-tag">Futuristic Stories</span>
        <h1>Welcome to Our Blog</h1>
        <p>Explore the latest technology, lifestyle, and creative content in a sleek dark interface.</p>
        <div class="hero-actions">
            <a href="<?php echo SITE_URL; ?>add-post.php" class="btn btn-primary">Add Post</a>
            <a href="<?php echo SITE_URL; ?>suggest-category.php" class="btn btn-secondary">Suggest Category</a>
        </div>
    </div>
    <div class="hero-panel glass-card">
        <div class="panel-item">
            <span class="panel-label">Trending</span>
            <strong>Technology</strong>
        </div>
        <div class="panel-item">
            <span class="panel-label">Top writer</span>
            <strong>Admin</strong>
        </div>
    </div>
</section>

<div class="blog-grid">
    <div class="main-content">
        <h1>Latest Posts</h1>
        
        <?php if(mysqli_num_rows($recent_posts) > 0): ?>
            <?php while($post = mysqli_fetch_assoc($recent_posts)): ?>
                <article class="post-card glass-card">
                    <?php if($post['featured_image']): ?>
                        <img src="<?php echo SITE_URL . 'uploads/' . $post['featured_image']; ?>" 
                             alt="<?php echo $post['title']; ?>" class="post-image">
                    <?php endif; ?>
                    
                    <div class="post-content">
                        <h2>
                            <a href="<?php echo SITE_URL; ?>post.php?slug=<?php echo $post['slug']; ?>">
                                <?php echo $post['title']; ?>
                            </a>
                        </h2>
                        
                        <div class="post-meta">
                            <span><i class="fas fa-user"></i> <?php echo !empty($post['author_name']) ? htmlspecialchars($post['author_name']) : 'Unknown'; ?></span>
                            <span><i class="fas fa-calendar"></i> <?php echo formatDate($post['created_at']); ?></span>
                            <span><i class="fas fa-folder"></i> <?php echo $post['category_name']; ?></span>
                        </div>
                        
                        <p class="post-excerpt">
                            <?php echo $post['excerpt'] ?: getExcerpt($post['content']); ?>
                        </p>
                        
                        <a href="<?php echo SITE_URL; ?>post.php?slug=<?php echo $post['slug']; ?>" 
                           class="read-more">Read More</a>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No posts found.</p>
        <?php endif; ?>
    </div>
    
    <aside class="sidebar">
        <div class="sidebar-widget glass-card">
            <h3>Categories</h3>
            <ul>
                <?php 
                $categories = getCategories();
                while($category = mysqli_fetch_assoc($categories)): 
                ?>
                    <li>
                        <a href="<?php echo SITE_URL; ?>category.php?slug=<?php echo $category['slug']; ?>">
                            <?php echo $category['name']; ?>
                        </a>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    </aside>
</div>

<?php include 'includes/footer.php'; ?>