<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Search Results';

$search_query = isset($_GET['q']) ? sanitize($_GET['q']) : '';

$results = [];
if (!empty($search_query)) {
    $query = "SELECT p.*, c.name as category_name, u.username as author_name 
              FROM posts p 
              LEFT JOIN categories c ON p.category_id = c.id 
              LEFT JOIN users u ON p.author_id = u.id 
              WHERE (p.title LIKE '%$search_query%' OR p.content LIKE '%$search_query%' OR p.excerpt LIKE '%$search_query%') 
              AND p.status = 'published' 
              ORDER BY p.created_at DESC";
    $results = mysqli_query($conn, $query);
}

?>

<?php include 'includes/header.php'; ?>

<div class="search-results">
    <h1 class="neon-text">Search Results</h1>
    
    <?php if (!empty($search_query)): ?>
        <p class="search-info">Searching for: "<strong><?php echo htmlspecialchars($search_query); ?></strong>"</p>
        
        <?php if(mysqli_num_rows($results) > 0): ?>
            <div class="search-grid">
                <?php while($post = mysqli_fetch_assoc($results)): ?>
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
                                <span><i class="fas fa-user"></i> <?php echo $post['author_name']; ?></span>
                                <span><i class="fas fa-calendar"></i> <?php echo formatDate($post['created_at']); ?></span>
                                <span><i class="fas fa-folder"></i> <?php echo $post['category_name']; ?></span>
                            </div>
                            
                            <p class="post-excerpt">
                                <?php echo $post['excerpt'] ?: getExcerpt($post['content']); ?>
                            </p>
                            
                            <a href="<?php echo SITE_URL; ?>post.php?slug=<?php echo $post['slug']; ?>" 
                               class="read-more pulse-animation">Read More</a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-results glass-card">
                <i class="fas fa-search" style="font-size: 3rem; color: #00ffff; margin-bottom: 1rem;"></i>
                <h3>No posts found</h3>
                <p>Try different keywords or check your spelling.</p>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="search-prompt glass-card">
            <i class="fas fa-search" style="font-size: 3rem; color: #00ffff; margin-bottom: 1rem;"></i>
            <h3>Search Our Blog</h3>
            <p>Enter keywords to find relevant posts.</p>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>