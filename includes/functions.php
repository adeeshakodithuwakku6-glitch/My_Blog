<?php
// Use absolute path based on document root
require_once $_SERVER['DOCUMENT_ROOT'] . '/My_Blog/config/database.php';

// Sanitize input
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

// Rest of the functions remain the same...

// Create slug
function createSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

// Redirect function
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if logged in user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Require admin access
function requireAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        redirect(SITE_URL . 'admin/login.php');
    }
}

// Get current user data
function getCurrentUser() {
    global $conn;
    if (!isLoggedIn()) {
        return null;
    }
    $user_id = intval($_SESSION['user_id']);
    $result = mysqli_query($conn, "SELECT id, username, email, role FROM users WHERE id = $user_id LIMIT 1");
    return $result ? mysqli_fetch_assoc($result) : null;
}

function getUserByIdentifier($identifier) {
    global $conn;
    $identifier = sanitize($identifier);
    $query = "SELECT * FROM users WHERE username = '$identifier' OR email = '$identifier' LIMIT 1";
    $result = mysqli_query($conn, $query);
    return $result ? mysqli_fetch_assoc($result) : null;
}

function registerUser($username, $email, $password) {
    global $conn;
    $username = sanitize($username);
    $email = sanitize($email);
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO users (username, email, password, role, created_at) VALUES ('$username', '$email', '$password_hash', 'user', NOW())";
    return mysqli_query($conn, $query);
}

function userExists($username, $email) {
    global $conn;
    $username = sanitize($username);
    $email = sanitize($email);
    $query = "SELECT id FROM users WHERE username = '$username' OR email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);
    return $result && mysqli_num_rows($result) > 0;
}

function generateUniqueSlug($title) {
    global $conn;
    $slug = createSlug($title);
    $base = $slug;
    $counter = 1;

    while (true) {
        $query = "SELECT id FROM posts WHERE slug = '$slug' LIMIT 1";
        $result = mysqli_query($conn, $query);
        if (!$result || mysqli_num_rows($result) === 0) {
            break;
        }
        $slug = $base . '-' . $counter;
        $counter++;
    }

    return $slug;
}

function createPost($title, $content, $excerpt, $category_id, $author_id, $featured_image = '', $status = 'draft') {
    global $conn;
    $title = sanitize($title);
    $content = sanitize($content);
    $excerpt = sanitize($excerpt);
    $category_id = intval($category_id);
    $author_id = intval($author_id);
    $featured_image = sanitize($featured_image);
    $slug = generateUniqueSlug($title);

    $query = "INSERT INTO posts (title, slug, content, excerpt, category_id, author_id, featured_image, status, created_at) 
              VALUES ('$title', '$slug', '$content', '$excerpt', $category_id, $author_id, '$featured_image', '$status', NOW())";
    return mysqli_query($conn, $query);
}

// Get post by slug
function getPostBySlug($slug) {
    global $conn;
    $slug = sanitize($slug);
    $query = "SELECT p.*, c.name as category_name, u.username as author_name 
              FROM posts p 
              LEFT JOIN categories c ON p.category_id = c.id 
              LEFT JOIN users u ON p.author_id = u.id 
              WHERE p.slug = '$slug' AND p.status = 'published'";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Get recent posts
function getRecentPosts($limit = 5) {
    global $conn;
    $query = "SELECT p.*, c.name as category_name, u.username as author_name 
              FROM posts p 
              LEFT JOIN categories c ON p.category_id = c.id 
              LEFT JOIN users u ON p.author_id = u.id 
              WHERE p.status = 'published' 
              ORDER BY p.created_at DESC 
              LIMIT $limit";
    return mysqli_query($conn, $query);
}

// Get posts by category
function getPostsByCategory($category_slug) {
    global $conn;
    $category_slug = sanitize($category_slug);
    $query = "SELECT p.*, c.name as category_name, u.username as author_name 
              FROM posts p 
              LEFT JOIN categories c ON p.category_id = c.id 
              LEFT JOIN users u ON p.author_id = u.id 
              WHERE c.slug = '$category_slug' AND p.status = 'published' 
              ORDER BY p.created_at DESC";
    return mysqli_query($conn, $query);
}

function categoryStatusColumnExists() {
    global $conn;
    $result = mysqli_query($conn, "SHOW COLUMNS FROM categories LIKE 'status'");
    return $result && mysqli_num_rows($result) > 0;
}

// Get all categories
function getCategories() {
    global $conn;
    if (categoryStatusColumnExists()) {
        return mysqli_query($conn, "SELECT * FROM categories WHERE status = 'approved' OR status IS NULL ORDER BY name");
    }
    return mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
}

// Get all categories for admin
function getAllCategories() {
    global $conn;
    if (categoryStatusColumnExists()) {
        return mysqli_query($conn, "SELECT * FROM categories ORDER BY status DESC, name");
    }
    return mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
}

// Format date
function formatDate($date) {
    return date('F j, Y', strtotime($date));
}

// Get post excerpt
function getExcerpt($content, $limit = 150) {
    $content = strip_tags($content);
    if (strlen($content) > $limit) {
        $content = substr($content, 0, $limit) . '...';
    }
    return $content;
}
?>