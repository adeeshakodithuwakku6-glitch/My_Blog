<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

if(!isset($_GET['id'])) {
    redirect('posts.php');
}

$id = (int)$_GET['id'];
$post = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM posts WHERE id = $id"));

if(!$post) {
    redirect('posts.php');
}

$categories = getCategories();
$page_title = 'Edit Post';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $slug = createSlug($title);
    $content = $_POST['content'];
    $excerpt = sanitize($_POST['excerpt']);
    $category_id = (int)$_POST['category_id'];
    $status = $_POST['status'];
    
    // Handle image upload
    $featured_image = $post['featured_image'];
    if(isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] == 0) {
        $target_dir = "../uploads/";
        $image_name = time() . '_' . basename($_FILES["featured_image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if(move_uploaded_file($_FILES["featured_image"]["tmp_name"], $target_file)) {
            // Delete old image
            if($post['featured_image'] && file_exists($target_dir . $post['featured_image'])) {
                unlink($target_dir . $post['featured_image']);
            }
            $featured_image = $image_name;
        }
    }
    
    $query = "UPDATE posts SET 
              title = '$title',
              slug = '$slug',
              content = '$content',
              excerpt = '$excerpt',
              featured_image = '$featured_image',
              category_id = $category_id,
              status = '$status'
              WHERE id = $id";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Post updated successfully!";
        redirect('posts.php');
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<?php include '../includes/admin-header.php'; ?>

<div class="admin-container">
    <h1>Edit Post</h1>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data" class="post-form">
        <div class="form-group">
            <label for="title">Title*</label>
            <input type="text" id="title" name="title" value="<?php echo $post['title']; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="content">Content*</label>
            <textarea id="content" name="content" rows="10" required><?php echo $post['content']; ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="excerpt">Excerpt</label>
            <textarea id="excerpt" name="excerpt" rows="3"><?php echo $post['excerpt']; ?></textarea>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id">
                    <option value="">Select Category</option>
                    <?php 
                    mysqli_data_seek($categories, 0);
                    while($category = mysqli_fetch_assoc($categories)): 
                        $selected = ($category['id'] == $post['category_id']) ? 'selected' : '';
                    ?>
                        <option value="<?php echo $category['id']; ?>" <?php echo $selected; ?>>
                            <?php echo $category['name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="draft" <?php echo $post['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                    <option value="published" <?php echo $post['status'] == 'published' ? 'selected' : ''; ?>>Published</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label for="featured_image">Featured Image</label>
            <?php if($post['featured_image']): ?>
                <div class="current-image">
                    <img src="<?php echo SITE_URL . 'uploads/' . $post['featured_image']; ?>" 
                         alt="Current featured image" style="max-width: 200px;">
                </div>
            <?php endif; ?>
            <input type="file" id="featured_image" name="featured_image" accept="image/*">
        </div>
        
        <button type="submit" class="btn btn-primary">Update Post</button>
    </form>
</div>

<?php include '../includes/admin-footer.php'; ?>