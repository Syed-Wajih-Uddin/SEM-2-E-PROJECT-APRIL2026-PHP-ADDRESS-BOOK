<?php
include 'includes/config.php';
$q = $conn->real_escape_string($_GET['q']);
$result = $conn->query("SELECT * FROM products WHERE name LIKE '%$q%' ORDER BY name");
$products = [];
while ($row = $result->fetch_assoc()) $products[] = $row;
echo json_encode($products);
