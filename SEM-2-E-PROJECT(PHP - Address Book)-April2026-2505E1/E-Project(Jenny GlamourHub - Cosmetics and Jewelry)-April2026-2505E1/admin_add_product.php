<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';
require_once 'includes/functions.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check authentication
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// Validate required fields
if (empty($_POST['category_id']) || empty($_POST['name']) || !isset($_POST['price'])) {
    echo json_encode(['success' => false, 'error' => 'Category, name, and price are required']);
    exit;
}

$category_id = (int)$_POST['category_id'];
$name = sanitize($_POST['name']);
$price = (float)$_POST['price'];
$description = isset($_POST['description']) ? sanitize($_POST['description']) : '';
$stock = isset($_POST['stock']) ? (int)$_POST['stock'] : 100;

// Image upload handling
$image_name = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

    $upload_dir = __DIR__ . '/assets/products/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);  
    }

    // Validate file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $_FILES['image']['tmp_name']);
    finfo_close($finfo);

    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($mime_type, $allowed_mimes)) {
        echo json_encode(['success' => false, 'error' => 'Invalid image format. Only JPG, PNG, GIF, WEBP allowed.']);
        exit;
    }

    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $image_name = uniqid() . '.' . $ext;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name)) {
        echo json_encode(['success' => false, 'error' => 'Failed to upload image']);
        exit;
    }
}

// Insert into database
$sql = "INSERT INTO products (category_id, name, price, description, stock, image) 
        VALUES ($category_id, '$name', $price, '$description', $stock, " . ($image_name ? "'$image_name'" : "NULL") . ")";

if ($conn->query($sql)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $conn->error]);
}
