<?php
session_start();
include 'includes/config.php';
header('Content-Type: application/json');

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid product ID']);
    exit;
}

if ($quantity <= 0) {
    unset($_SESSION['cart'][$product_id]);
} else {
    $_SESSION['cart'][$product_id] = $quantity;
}

$cart = $_SESSION['cart'];
$items = [];
$total = 0;
foreach ($cart as $pid => $qty) {
    $result = $conn->query("SELECT name, price FROM products WHERE id = $pid");
    if ($row = $result->fetch_assoc()) {
        $subtotal = round($row['price'] * $qty, 2);
        $items[] = [
            'id' => $pid,
            'name' => $row['name'],
            'quantity' => $qty,
            'price' => (float)$row['price'],
            'subtotal' => $subtotal
        ];
        $total += $subtotal;
    }
}
$total = round($total, 2);
echo json_encode(['success' => true, 'cart' => $items, 'total' => $total, 'item_count' => array_sum($cart)]);
