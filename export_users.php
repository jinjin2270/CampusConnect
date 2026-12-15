<?php
require 'db.php';
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { exit("Unauthorized"); }

// Set headers to force file download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=users_report_' . date('Y-m-d') . '.csv');

// Create a file pointer connected to the output stream
$output = fopen('php://output', 'w');

// Set the column headers for the CSV
fputcsv($output, array('ID', 'Full Name', 'Email', 'Role', 'Registration Date'));

// Fetch users from database
$stmt = $pdo->query("SELECT id, full_name, email, role, created_at FROM users ORDER BY id ASC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}

fclose($output);
exit();
?>