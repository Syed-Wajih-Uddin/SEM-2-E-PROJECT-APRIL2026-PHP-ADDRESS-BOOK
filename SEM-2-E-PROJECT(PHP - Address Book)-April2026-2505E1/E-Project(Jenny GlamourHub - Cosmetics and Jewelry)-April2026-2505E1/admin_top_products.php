<?php
error_reporting(0); // Turn off error reporting to avoid breaking JSON
ini_set('display_errors', 0);

require_once 'includes/config.php';
require_once 'includes/functions.php';

session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$sql = "SELECT p.name, SUM(oi.quantity) as total_sold, SUM(oi.quantity * oi.price) as revenue 
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        GROUP BY p.id 
        ORDER BY total_sold DESC 
        LIMIT 10";
$result = $conn->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'name' => $row['name'],
            'total_sold' => (int)$row['total_sold'],
            'revenue' => (float)$row['revenue']
        ];
    }
}
echo json_encode($data);
