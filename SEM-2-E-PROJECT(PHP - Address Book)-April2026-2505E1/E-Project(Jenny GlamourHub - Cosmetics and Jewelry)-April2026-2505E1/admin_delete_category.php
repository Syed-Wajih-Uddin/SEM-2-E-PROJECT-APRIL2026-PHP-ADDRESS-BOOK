<?php
include 'includes/config.php';
session_start();
if (!isset($_SESSION['admin_logged_in'])) die(json_encode(['error' => 'Unauthorized']));
$id = (int)$_POST['id'];
if ($conn->query("DELETE FROM categories WHERE id=$id")) echo json_encode(['success' => true]);
else echo json_encode(['success' => false]);
