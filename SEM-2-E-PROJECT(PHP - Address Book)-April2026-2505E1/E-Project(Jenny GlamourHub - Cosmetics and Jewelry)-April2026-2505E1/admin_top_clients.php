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

$sql = "SELECT c.name, COUNT(o.id) as total_orders, SUM(o.total_amount) as total_spent 
        FROM clients c 
        JOIN orders o ON c.id = o.client_id 
        GROUP BY c.id 
        ORDER BY total_spent DESC 
        LIMIT 10";
$result = $conn->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'name' => $row['name'],
            'total_orders' => (int)$row['total_orders'],
            'total_spent' => (float)$row['total_spent']
        ];
    }
}
echo json_encode($data);
