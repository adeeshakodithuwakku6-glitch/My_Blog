<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$category_slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';
if (empty($category_slug)) {
    redirect('index.php');
}

// Get category info safely
$category_query = "SELECT * FROM categories WHERE slug = '$category_slug' LIMIT 1";
$category_result = mysqli_query($conn, $category_query);

if (!$category_result || mysqli_num_rows($category_result) === 0) {
    redirect('index.php');
}

$category = mysqli_fetch_assoc($category_result);
$posts = getPostsByCategory($category_slug);
$page_title = $category['name'];
?>

<?php include 'includes/header.php'; ?>

<h1>Category: <?php echo $category['name']; ?></h1>

<?php if(mysqli_num_rows($posts) > 0): ?>
    <div class="blog-grid">
        <?php while($post = mysqli_fetch_assoc($posts)): ?>
            <article class="post-card">
                <h2>
                    <a href="<?php echo SITE_URL; ?>post.php?slug=<?php echo $post['slug']; ?>">
                        <?php echo $post['title']; ?>
                    </a>
                </h2>
                <div class="post-meta">
                    <span><?php echo formatDate($post['created_at']); ?></span>
                </div>
                <p><?php echo $post['excerpt'] ?: getExcerpt($post['content']); ?></p>
            </article>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <p>No posts in this category yet.</p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>