<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$page_title = 'Manage Posts';

// Get all posts
$posts = mysqli_query($conn, 
    "SELECT p.*, c.name as category_name, u.username 
     FROM posts p 
     LEFT JOIN categories c ON p.category_id = c.id 
     LEFT JOIN users u ON p.author_id = u.id 
     ORDER BY p.created_at DESC"
);
?>

<?php include '../includes/admin-header.php'; ?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Manage Posts</h1>
        <a href="add-post.php" class="btn btn-primary">Add New Post</a>
    </div>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Author</th>
                <th>Status</th>
                <th>Views</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($post = mysqli_fetch_assoc($posts)): ?>
            <tr>
                <td><?php echo $post['id']; ?></td>
                <td><?php echo $post['title']; ?></td>
                <td><?php echo $post['category_name']; ?></td>
                <td><?php echo $post['username']; ?></td>
                <td>
                    <span class="status-<?php echo $post['status']; ?>">
                        <?php echo ucfirst($post['status']); ?>
                    </span>
                </td>
                <td><?php echo $post['views']; ?></td>
                <td><?php echo formatDate($post['created_at']); ?></td>
                <td class="actions">
                    <a href="edit-post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="delete-post.php?id=<?php echo $post['id']; ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure?')">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/admin-footer.php'; ?>