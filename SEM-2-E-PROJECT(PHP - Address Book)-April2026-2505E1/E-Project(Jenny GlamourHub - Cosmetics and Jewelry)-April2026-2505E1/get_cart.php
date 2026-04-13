<?php
session_start();
include 'includes/config.php';
header('Content-Type: application/json');

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$items = [];
$total = 0;

foreach ($cart as $product_id => $quantity) {
    $result = $conn->query("SELECT name, price FROM products WHERE id = $product_id");
    if ($result && $row = $result->fetch_assoc()) {
        $subtotal = round($row['price'] * $quantity, 2);
        $items[] = [
            'id' => $product_id,
            'name' => $row['name'],
            'quantity' => $quantity,
            'price' => (float)$row['price'],
            'subtotal' => $subtotal
        ];
        $total += $subtotal;
    }
}
$total = round($total, 2);
echo json_encode(['items' => $items, 'total' => $total]);
