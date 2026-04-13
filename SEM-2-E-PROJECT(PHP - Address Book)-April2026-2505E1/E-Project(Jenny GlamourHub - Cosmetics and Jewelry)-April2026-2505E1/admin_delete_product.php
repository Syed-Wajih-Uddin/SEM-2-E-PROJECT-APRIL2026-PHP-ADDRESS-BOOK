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

// Validate product ID
if (empty($_POST['id']) || !is_numeric($_POST['id'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid product ID']);
    exit;
}

$id = (int)$_POST['id'];

// Check if product exists
$check = $conn->query("SELECT id FROM products WHERE id = $id");
if ($check->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Product not found']);
    exit;
}

// Get image filename 
$img = $conn->query("SELECT image FROM products WHERE id = $id")->fetch_assoc();
if ($img && !empty($img['image'])) {
    $image_path = "../assets/products/" . basename($img['image']);
    if (file_exists($image_path)) {
        unlink($image_path);
    }
}

// Delete product from database
if ($conn->query("DELETE FROM products WHERE id = $id")) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $conn->error]);
}
