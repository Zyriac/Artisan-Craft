<?php
session_start();
header('Content-Type: application/json');
include 'db_connection.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in first.']);
    exit();
}

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);
$product_id = $data['product_id'] ?? null;
$customer_id = $_SESSION['user_id'];

if (!$product_id) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid product ID.']);
    exit();
}

// Prepare DELETE statement
$stmt = $conn->prepare("DELETE FROM wishlist WHERE customer_id = ? AND product_id = ?");
if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
    exit();
}

$stmt->bind_param('ss', $customer_id, $product_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['status' => 'success', 'message' => 'Removed from wishlist.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Item not found in your wishlist.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to remove item: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
