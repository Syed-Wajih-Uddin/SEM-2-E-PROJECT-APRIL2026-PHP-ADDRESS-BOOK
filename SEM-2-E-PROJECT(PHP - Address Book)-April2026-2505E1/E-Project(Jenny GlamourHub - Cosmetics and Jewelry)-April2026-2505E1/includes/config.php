<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'jenny_ecommerce';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die(json_encode(['error' => 'Connection failed: ' . $conn->connect_error]));
}

$conn->set_charset("utf8");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123');
