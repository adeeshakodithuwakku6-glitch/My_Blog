<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$currentUser = getCurrentUser();
$categories_result = getCategories();
$categories = [];
if ($categories_result) {
    while ($category = mysqli_fetch_assoc($categories_result)) {
        $categories[] = $category;
    }
}
$category_count = count($categories);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $excerpt = sanitize($_POST['excerpt']);
    $content = sanitize($_POST['content']);
    $category_id = intval($_POST['category_id']);
    $featured_image = isset($_POST['featured_image']) ? sanitize($_POST['featured_image']) : '';
    $status = $currentUser['role'] === 'admin' ? 'published' : 'draft';

    if (isset($_FILES['featured_image_file']) && $_FILES['featured_image_file']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['featured_image_file']['tmp_name'];
        $imageInfo = getimagesize($tmpName);
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if ($imageInfo && in_array($imageInfo['mime'], $allowedTypes)) {
            $imageExtension = strtolower(pathinfo($_FILES['featured_image_file']['name'], PATHINFO_EXTENSION));
            $imageName = time() . '_' . uniqid() . '.' . $imageExtension;
            $uploadDir = __DIR__ . '/uploads/';

            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            if (move_uploaded_file($tmpName, $uploadDir . $imageName)) {
                $featured_image = $imageName;
            } else {
                $error = 'Unable to upload the image. Please try again.';
            }
        } else {
            $error = 'Please upload a valid image file (jpg, png, gif, webp).';
        }
    }

    if (empty($title) || empty($content) || empty($category_id)) {
        $error = 'Please fill in the title, category, and content fields.';
    } else {
        if (empty($error) && createPost($title, $content, $excerpt, $category_id, $currentUser['id'], $featured_image, $status)) {
            $success = 'Your post has been saved ' . ($status === 'published' ? 'and published.' : 'as a draft for review.');
        } elseif (empty($error)) {
            $error = 'Unable to save your post. Please try again.';
        }
    }
}

$page_title = 'Add Post';
?>

<?php include 'includes/header.php'; ?>

<section class="auth-page">
    <div class="auth-card glass-card">
        <h1>Add New Post</h1>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="auth-form">
            <div class="form-group">
                <label for="title">Post Title</label>
                <input type="text" id="title" name="title" value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="category_id">Category</label>
                <?php if ($category_count > 0): ?>
                    <select id="category_id" name="category_id" required>
                        <option value="">Select a category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" <?php echo (isset($category_id) && $category_id == $category['id']) ? 'selected' : ''; ?> >
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php else: ?>
                    <select id="category_id" name="category_id" disabled>
                        <option value="">No categories available</option>
                    </select>
                    <p class="alert alert-info" style="margin-top: 0.75rem;">
                        No categories are available yet. Please ask an admin to add categories or <a href="suggest-category.php">suggest a new category</a> from your account.
                    </p>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="excerpt">Excerpt</label>
                <textarea id="excerpt" name="excerpt" rows="3"><?php echo isset($excerpt) ? htmlspecialchars($excerpt) : ''; ?></textarea>
            </div>
            <div class="form-group">
                <label for="content">Content</label>
                <textarea id="content" name="content" rows="10" required><?php echo isset($content) ? htmlspecialchars($content) : ''; ?></textarea>
            </div>
            <div class="form-group">
                <label for="featured_image">Featured Image Filename (optional)</label>
                <input type="text" id="featured_image" name="featured_image" value="<?php echo isset($featured_image) ? htmlspecialchars($featured_image) : ''; ?>" placeholder="example.jpg">
            </div>
            <div class="form-group">
                <label for="featured_image_file">Upload Featured Image</label>
                <input type="file" id="featured_image_file" name="featured_image_file" accept="image/*">
                <small>Upload a jpg, png, gif, or webp file. Leave blank to use a filename instead.</small>
            </div>
            <button type="submit" class="btn btn-primary">Submit Post</button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>