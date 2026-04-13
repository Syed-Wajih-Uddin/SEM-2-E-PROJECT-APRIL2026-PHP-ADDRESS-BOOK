<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';
require_once 'includes/functions.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if cart exists and is not empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo json_encode(['success' => false, 'error' => 'Your cart is empty']);
    exit;
}

// Validate required POST fields
$required = ['name', 'address', 'email', 'cell_phone'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        echo json_encode(['success' => false, 'error' => ucfirst($field) . ' is required']);
        exit;
    }
}

// Sanitize inputs
$name = sanitize($_POST['name']);
$address = sanitize($_POST['address']);
$email = sanitize($_POST['email']);
$work_phone = isset($_POST['work_phone']) ? sanitize($_POST['work_phone']) : '';
$cell_phone = sanitize($_POST['cell_phone']);
$dob = !empty($_POST['dob']) ? $_POST['dob'] : null;
$category = isset($_POST['category']) ? sanitize($_POST['category']) : '';
$remarks = isset($_POST['remarks']) ? sanitize($_POST['remarks']) : '';

// Check if client exists by email
$check = $conn->query("SELECT id FROM clients WHERE email = '$email'");
if ($check && $check->num_rows > 0) {
    $client = $check->fetch_assoc();
    $client_id = $client['id'];
} else {
    $sql = "INSERT INTO clients (name, address, email, work_phone, cell_phone, date_of_birth, category, remarks) 
            VALUES ('$name', '$address', '$email', '$work_phone', '$cell_phone', " . ($dob ? "'$dob'" : "NULL") . ", '$category', '$remarks')";
    if ($conn->query($sql)) {
        $client_id = $conn->insert_id;
    } else {
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $conn->error]);
        exit;
    }
}

// Calculate total and prepare order items
$cart = $_SESSION['cart'];
$total = 0;
$items = [];

foreach ($cart as $product_id => $quantity) {
    $result = $conn->query("SELECT price FROM products WHERE id = $product_id");
    if ($result && $row = $result->fetch_assoc()) {
        $price = $row['price'];
        $subtotal = $price * $quantity;
        $total += $subtotal;
        $items[] = [
            'product_id' => $product_id,
            'quantity' => $quantity,
            'price' => $price
        ];
    } else {

        echo json_encode(['success' => false, 'error' => "Product ID $product_id not found"]);
        exit;
    }
}

// Insert order
$order_sql = "INSERT INTO orders (client_id, total_amount, status) VALUES ($client_id, $total, 'pending')";
if ($conn->query($order_sql)) {
    $order_id = $conn->insert_id;
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to create order: ' . $conn->error]);
    exit;
}

// Insert order items
foreach ($items as $item) {
    $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                 VALUES ($order_id, {$item['product_id']}, {$item['quantity']}, {$item['price']})";
    if (!$conn->query($item_sql)) {
        error_log("Order item insert failed: " . $conn->error);
    }
}

// Clear the cart
unset($_SESSION['cart']);

// Return success with order details
echo json_encode([
    'success' => true,
    'order_id' => $order_id,
    'order_date' => date('F j, Y \a\t g:i A')
]);
