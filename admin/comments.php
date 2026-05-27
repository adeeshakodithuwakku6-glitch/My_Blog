<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$page_title = 'Manage Comments';

// Update comment status
if(isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    if(in_array($action, ['approve', 'spam', 'delete'])) {
        if($action == 'delete') {
            mysqli_query($conn, "DELETE FROM comments WHERE id = $id");
            $_SESSION['success'] = "Comment deleted!";
        } else {
            $status = ($action == 'approve') ? 'approved' : 'spam';
            mysqli_query($conn, "UPDATE comments SET status = '$status' WHERE id = $id");
            $_SESSION['success'] = "Comment " . $status . "!";
        }
    }
    redirect('comments.php');
}

// Get all comments
$comments = mysqli_query($conn, 
    "SELECT c.*, p.title as post_title 
     FROM comments c 
     LEFT JOIN posts p ON c.post_id = p.id 
     ORDER BY c.created_at DESC"
);
?>

<?php include '../includes/admin-header.php'; ?>

<div class="admin-container">
    <h1>Manage Comments</h1>
    
    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Author</th>
                <th>Comment</th>
                <th>Post</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($comment = mysqli_fetch_assoc($comments)): ?>
            <tr>
                <td><?php echo $comment['id']; ?></td>
                <td>
                    <?php echo $comment['user_name']; ?><br>
                    <small><?php echo $comment['user_email']; ?></small>
                </td>
                <td><?php echo substr($comment['content'], 0, 100); ?>...</td>
                <td><?php echo $comment['post_title']; ?></td>
                <td>
                    <span class="status-<?php echo $comment['status']; ?>">
                        <?php echo ucfirst($comment['status']); ?>
                    </span>
                </td>
                <td><?php echo formatDate($comment['created_at']); ?></td>
                <td class="actions">
                    <?php if($comment['status'] != 'approved'): ?>
                        <a href="comments.php?action=approve&id=<?php echo $comment['id']; ?>" 
                           class="btn btn-sm btn-success" title="Approve">
                            <i class="fas fa-check"></i>
                        </a>
                    <?php endif; ?>
                    
                    <?php if($comment['status'] != 'spam'): ?>
                        <a href="comments.php?action=spam&id=<?php echo $comment['id']; ?>" 
                           class="btn btn-sm btn-warning" title="Mark as Spam">
                            <i class="fas fa-ban"></i>
                        </a>
                    <?php endif; ?>
                    
                    <a href="comments.php?action=delete&id=<?php echo $comment['id']; ?>" 
                       class="btn btn-sm btn-danger" title="Delete"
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