<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    die("Access Denied");
}

if (isset($_GET['file'])) {
    $file = basename($_GET['file']); // Basic security
    $filepath = 'uploads/products/' . $file;

    // In a real app, verify USER bought this file by querying orders/order_items
    // For now, assuming if they have the link from orders.php, it's okay (weak security, but fits demo scope)

    if (file_exists($filepath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($filepath) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    } else {
        echo "File not found.";
    }
}
?>