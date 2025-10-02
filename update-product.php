<?php
session_start();
include 'db_connection.php'; // same folder

// Protect page: only admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    echo "Access denied.";
    exit();
}

// Check required POST fields
if (!isset($_POST['product_id'], $_POST['name'], $_POST['description'], $_POST['price'], $_POST['stock_quantity'])) {
    echo "All fields are required.";
    exit();
}

$product_id = $_POST['product_id'];
$name = trim($_POST['name']);
$description = trim($_POST['description']);
$price = floatval($_POST['price']);
$stock_quantity = intval($_POST['stock_quantity']);

// Validate basic input
if ($name === '' || $price < 0 || $stock_quantity < 0) {
    echo "Invalid input values.";
    exit();
}

// Update product in database
$stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock_quantity=? WHERE product_id=?");
$stmt->bind_param("ssdis", $name, $description, $price, $stock_quantity, $product_id);


if ($stmt->execute()) {
    echo "Product updated successfully!";
} else {
    echo "Failed to update product: " . $stmt->error;
}

$stmt->close();
$conn->close();
