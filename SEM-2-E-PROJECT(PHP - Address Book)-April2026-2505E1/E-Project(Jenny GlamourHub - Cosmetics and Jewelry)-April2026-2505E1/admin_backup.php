<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';
require_once 'includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    die("Unauthorized – please log in as admin.");
}

$mysqldump = 'C:\xampp\mysql\bin\mysqldump.exe';

$backup_file = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
$backup_path = sys_get_temp_dir() . '/' . $backup_file;

$command = "$mysqldump --user={$user} --password={$password} --host={$host} {$database} > \"$backup_path\" 2>&1";

exec($command, $output, $return_var);

if ($return_var === 0 && file_exists($backup_path) && filesize($backup_path) > 0) {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $backup_file . '"');
    header('Content-Length: ' . filesize($backup_path));
    readfile($backup_path);
    unlink($backup_path);
    exit;
} else {
    $error_msg = "Backup failed. Return code: $return_var<br>";
    if (!empty($output)) {
        $error_msg .= "Command output:<br>" . implode("<br>", $output);
    }
    die($error_msg);
}
