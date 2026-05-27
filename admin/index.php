<?php
// This works because we're using absolute path from document root
require_once $_SERVER['DOCUMENT_ROOT'] . '/My_Blog/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/My_Blog/includes/functions.php';

requireAdmin();

$page_title = 'Dashboard';

// Get stats
$total_posts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM posts"))['count'];
$published_posts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM posts WHERE status='published'"))['count'];
$total_categories = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM categories"))['count'];
$total_comments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM comments"))['count'];

$recent_posts = mysqli_query($conn, "SELECT p.*, c.name as category_name FROM posts p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC LIMIT 5");
?>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/My_Blog/includes/admin-header.php'; ?>

<div class="admin-main">
    <div class="admin-topbar">
        <h1>Dashboard</h1>
    </div>
    
    <div class="admin-container">
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-newspaper"></i>
                <div class="stat-info">
                    <h3><?php echo $total_posts; ?></h3>
                    <p>Total Posts</p>
                </div>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-check-circle"></i>
                <div class="stat-info">
                    <h3><?php echo $published_posts; ?></h3>
                    <p>Published Posts</p>
                </div>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-folder"></i>
                <div class="stat-info">
                    <h3><?php echo $total_categories; ?></h3>
                    <p>Categories</p>
                </div>
            </div>
            
            <div class="stat-card warning">
                <i class="fas fa-comments"></i>
                <div class="stat-info">
                    <h3><?php echo $total_comments; ?></h3>
                    <p>Comments</p>
                </div>
            </div>
        </div>
        
        <div class="recent-posts">
            <h2>Recent Posts</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($post = mysqli_fetch_assoc($recent_posts)): ?>
                        <tr>
                            <td><?php echo $post['title']; ?></td>
                            <td><?php echo $post['category_name']; ?></td>
                            <td><?php echo ucfirst($post['status']); ?></td>
                            <td><?php echo formatDate($post['created_at']); ?></td>
                            <td>
                                <a href="edit-post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="delete-post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/My_Blog/includes/admin-footer.php'; ?>