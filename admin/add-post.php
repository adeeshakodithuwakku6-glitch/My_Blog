<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$page_title = 'Add New Post';

// Get categories
$categories = getCategories();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $slug = createSlug($title);
    $content = $_POST['content'];
    $excerpt = sanitize($_POST['excerpt']);
    $category_id = (int)$_POST['category_id'];
    $status = $_POST['status'];
    $author_id = $_SESSION['user_id'];
    
    // Handle image upload
    $featured_image = '';
    if(isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] == 0) {
        $target_dir = "../uploads/";
        $image_name = time() . '_' . basename($_FILES["featured_image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if(move_uploaded_file($_FILES["featured_image"]["tmp_name"], $target_file)) {
            $featured_image = $image_name;
        }
    }
    
    $query = "INSERT INTO posts (title, slug, content, excerpt, featured_image, category_id, author_id, status) 
              VALUES ('$title', '$slug', '$content', '$excerpt', '$featured_image', $category_id, $author_id, '$status')";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Post created successfully!";
        redirect('posts.php');
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<?php include '../includes/admin-header.php'; ?>

<div class="admin-container">
    <h1>Add New Post</h1>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data" class="post-form">
        <div class="form-group">
            <label for="title">Title*</label>
            <input type="text" id="title" name="title" required>
        </div>
        
        <div class="form-group">
            <label for="content">Content*</label>
            <textarea id="content" name="content" rows="10" required></textarea>
        </div>
        
        <div class="form-group">
            <label for="excerpt">Excerpt</label>
            <textarea id="excerpt" name="excerpt" rows="3"></textarea>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id">
                    <option value="">Select Category</option>
                    <?php while($category = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?php echo $category['id']; ?>">
                            <?php echo $category['name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label for="featured_image">Featured Image</label>
            <input type="file" id="featured_image" name="featured_image" accept="image/*">
        </div>
        
        <button type="submit" class="btn btn-primary">Publish Post</button>
    </form>
</div>

<?php include '../includes/admin-footer.php'; ?>