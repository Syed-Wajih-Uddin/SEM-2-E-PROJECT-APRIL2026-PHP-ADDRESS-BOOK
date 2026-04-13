<?php
header('Content-Type: application/json');
include 'includes/config.php';

$result = $conn->query("SELECT id, name FROM categories ORDER BY id ASC");
$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}
echo json_encode($categories);
?>