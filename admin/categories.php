<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$page_title = 'Manage Categories';

// Add category
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $name = sanitize($_POST['name']);
    $slug = createSlug($name);
    $description = sanitize($_POST['description']);
    
    if (categoryStatusColumnExists()) {
        $query = "INSERT INTO categories (name, slug, description, status) VALUES ('$name', '$slug', '$description', 'approved')";
    } else {
        $query = "INSERT INTO categories (name, slug, description) VALUES ('$name', '$slug', '$description')";
    }
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Category added successfully!";
    } else {
        $_SESSION['error'] = "Error adding category!";
    }
    redirect('categories.php');
}

// Approve category
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['approve_category'])) {
    $category_id = intval($_POST['category_id']);
    if (categoryStatusColumnExists()) {
        $query = "UPDATE categories SET status = 'approved' WHERE id = $category_id";
        if(mysqli_query($conn, $query)) {
            $_SESSION['success'] = "Category approved successfully!";
        } else {
            $_SESSION['error'] = "Error approving category!";
        }
    } else {
        $_SESSION['error'] = "The category status system is not available on this database.";
    }
    redirect('categories.php');
}

// Get all categories including pending ones
$categories = getAllCategories();
?>

<?php include '../includes/admin-header.php'; ?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Manage Categories</h1>
    </div>
    
    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    
    <div class="admin-grid">
        <div class="add-category-form">
            <h2>Add New Category</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="name">Category Name*</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"></textarea>
                </div>
                
                <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
            </form>
        </div>
        
        <div class="categories-list">
            <h2>Existing Categories</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($category = mysqli_fetch_assoc($categories)): ?>
                    <tr>
                        <td><?php echo $category['id']; ?></td>
                        <td><?php echo $category['name']; ?></td>
                        <td><?php echo $category['slug']; ?></td>
                        <td>
                            <span class="status-<?php echo $category['status'] ?? 'approved'; ?>">
                                <?php echo ucfirst($category['status'] ?? 'approved'); ?>
                            </span>
                        </td>
                        <td class="actions">
                            <?php if(($category['status'] ?? 'approved') === 'pending'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                                    <button type="submit" name="approve_category" class="btn btn-sm btn-success">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                </form>
                            <?php endif; ?>
                            <a href="#" class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this category?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/admin-footer.php'; ?>