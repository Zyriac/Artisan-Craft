<?php
session_start();
include 'db_connection.php';

// Protect page: only admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    echo "Access denied.";
    exit();
}

// Get product ID
if (isset($_POST['id'])) {
    $product_id = $_POST['id'];

    // Delete the product
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("s", $product_id);

    if ($stmt->execute()) {
        echo "Product deleted successfully!";
    } else {
        echo "Failed to delete product: " . $conn->error;
    }
    $stmt->close();
} else {
    echo "No product ID provided.";
}
?>
