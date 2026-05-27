<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/My_Blog/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/My_Blog/includes/functions.php';

if(!isset($_GET['slug'])) {
    redirect('index.php');
}

$post_slug = $_GET['slug'];
$post = getPostBySlug($post_slug);

if(!$post) {
    redirect('index.php');
}

$page_title = $post['title'];
?>

<?php include 'includes/header.php'; ?>

<article class="single-post glass-card">
    <?php if($post['featured_image']): ?>
        <img src="<?php echo SITE_URL . 'uploads/' . $post['featured_image']; ?>" 
             alt="<?php echo $post['title']; ?>" class="post-image">
    <?php endif; ?>
    
    <h1><?php echo $post['title']; ?></h1>
    
    <div class="post-meta">
        <span><i class="fas fa-user"></i> <?php echo $post['author_name']; ?></span>
        <span><i class="fas fa-calendar"></i> <?php echo formatDate($post['created_at']); ?></span>
        <span><i class="fas fa-folder"></i> <?php echo $post['category_name']; ?></span>
    </div>
    
    <div class="post-content">
        <?php echo $post['content']; ?>
    </div>
</article>

<?php include 'includes/footer.php'; ?>