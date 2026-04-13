<?php
function sanitize($data)
{
    global $conn;
    return $conn->real_escape_string(htmlspecialchars(trim($data)));
}

function jsonResponse($data)
{
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function isAdminLoggedIn()
{
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function getCart()
{
    return isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
}

function saveCart($cart)
{
    $_SESSION['cart'] = $cart;
}

function calculateCartTotal($cart)
{
    global $conn;
    $total = 0;
    foreach ($cart as $id => $qty) {
        $result = $conn->query("SELECT price FROM products WHERE id = $id");
        if ($row = $result->fetch_assoc()) {
            $total += $row['price'] * $qty;
        }
    }
    return $total;
}
