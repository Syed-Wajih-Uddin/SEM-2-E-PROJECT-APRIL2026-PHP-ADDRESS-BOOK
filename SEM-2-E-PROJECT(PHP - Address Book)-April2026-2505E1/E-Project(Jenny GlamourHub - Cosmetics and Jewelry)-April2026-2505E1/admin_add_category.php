<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';
require_once 'includes/functions.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized – please log in again']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['name'])) {
    echo json_encode(['success' => false, 'error' => 'Category name required']);
    exit;
}

$name = sanitize($_POST['name']);

$check = $conn->query("SELECT id FROM categories WHERE name = '$name'");
if ($check && $check->num_rows > 0) {
    echo json_encode(['success' => false, 'error' => 'Category already exists']);
    exit;
}

$sql = "INSERT INTO categories (name) VALUES ('$name')";
if ($conn->query($sql)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $conn->error]);
}
