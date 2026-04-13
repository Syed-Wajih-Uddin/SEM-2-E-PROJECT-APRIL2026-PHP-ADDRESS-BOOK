<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once 'includes/config.php';
require_once 'includes/functions.php';

session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$total_products = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$total_categories = $conn->query("SELECT COUNT(*) as c FROM categories")->fetch_assoc()['c'];
$total_orders = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$total_clients = $conn->query("SELECT COUNT(*) as c FROM clients")->fetch_assoc()['c'];

echo json_encode([
    'total_products' => (int)$total_products,
    'total_categories' => (int)$total_categories,
    'total_orders' => (int)$total_orders,
    'total_clients' => (int)$total_clients
]);
