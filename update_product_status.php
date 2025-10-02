<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include 'db_connection.php';

// Make sure only admin can approve
if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

if (!isset($_POST['id'], $_POST['status'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
    exit;
}

$product_id = $_POST['id'];
$status     = $_POST['status'];

// Prevent SQL injection by prepared statements
$stmt = $conn->prepare("UPDATE products SET status=? WHERE product_id=?");
$stmt->bind_param("ss", $status, $product_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => "Product $status successfully!"]);
} else {
    echo json_encode(['status' => 'error', 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
