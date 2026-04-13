<?php
header('Content-Type: application/json');
include 'includes/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$cat = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

if ($id > 0) {
    $sql = "SELECT * FROM products WHERE id = $id";
} elseif ($cat > 0) {
    $sql = "SELECT * FROM products WHERE category_id = $cat ORDER BY id ASC";
} else {
    $sql = "SELECT * FROM products ORDER BY id ASC";
}

$result = $conn->query($sql);
$products = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
echo json_encode($products);
?>