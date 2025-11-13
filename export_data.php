<?php
session_start();
include 'koneksi_pgsql.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle export request
if (isset($_GET['export'])) {
    $table = $_GET['table'] ?? 'mahasiswa';
    
    // Set headers for download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $table . '_export_' . date('Y-m-d') . '.csv');
    
    $output = fopen('php://output', 'w');
    
    // Get data
    $sql = "SELECT * FROM $table";
    $result = pg_query($koneksi, $sql);
    
    // Write headers
    $first_row = pg_fetch_assoc($result);
    if ($first_row) {
        fputcsv($output, array_keys($first_row));
        // Write first row
        fputcsv($output, $first_row);
        // Write remaining rows
        while ($row = pg_fetch_assoc($result)) {
            fputcsv($output, $row);
        }
    }
    
    fclose($output);
    exit();
}
?>