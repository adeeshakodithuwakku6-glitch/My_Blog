<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$currentUser = getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);

    if (empty($name)) {
        $error = 'Category name is required.';
    } else {
        $slug = createSlug($name);

        // Check if category already exists
        $check_query = "SELECT id FROM categories WHERE name = '$name' OR slug = '$slug' LIMIT 1";
        $check_result = mysqli_query($conn, $check_query);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = 'A category with this name already exists.';
        } else {
            if (categoryStatusColumnExists()) {
                $query = "INSERT INTO categories (name, slug, description, status) VALUES ('$name', '$slug', '$description', 'pending')";
            } else {
                $query = "INSERT INTO categories (name, slug, description) VALUES ('$name', '$slug', '$description')";
            }
            if (mysqli_query($conn, $query)) {
                if (categoryStatusColumnExists()) {
                    $success = 'Your category suggestion has been submitted for review. Thank you!';
                } else {
                    $success = 'Your category suggestion has been submitted. It will appear once approved by an admin.';
                }
            } else {
                $error = 'Unable to submit your suggestion. Please try again.';
            }
        }
    }
}

$page_title = 'Suggest Category';
?>

<?php include 'includes/header.php'; ?>

<section class="auth-page">
    <div class="auth-card glass-card">
        <h1>Suggest New Category</h1>
        <p>Help us grow our blog by suggesting new categories for posts.</p>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <div class="form-group">
                <label for="name">Category Name *</label>
                <input type="text" id="name" name="name" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                <small>What should this category be called?</small>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" placeholder="Describe what types of posts would belong in this category..."><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Suggestion</button>
        </form>

        <div class="existing-categories">
            <h3>Existing Categories</h3>
            <p>You can suggest categories that don't already exist:</p>
            <ul>
                <?php
                $categories = getCategories();
                while ($category = mysqli_fetch_assoc($categories)): ?>
                    <li><?php echo htmlspecialchars($category['name']); ?> - <?php echo htmlspecialchars($category['description']); ?></li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>