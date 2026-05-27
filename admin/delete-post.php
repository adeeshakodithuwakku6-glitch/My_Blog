<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Get post to delete image
    $post = mysqli_fetch_assoc(mysqli_query($conn, "SELECT featured_image FROM posts WHERE id = $id"));
    
    if($post && $post['featured_image']) {
        $image_path = "../uploads/" . $post['featured_image'];
        if(file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    mysqli_query($conn, "DELETE FROM posts WHERE id = $id");
    $_SESSION['success'] = "Post deleted successfully!";
}

redirect('posts.php');
?>