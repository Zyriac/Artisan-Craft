<?php
session_start();
header('Content-Type: application/json');
include 'db_connection.php'; // DB connection

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in to add items to cart.']);
    exit();
}

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);
$product_id = $input['product_id'] ?? null;

if (!$product_id) {
    echo json_encode(['status' => 'error', 'message' => 'No product selected.']);
    exit();
}

$customer_id = $_SESSION['user_id'];

// ✅ Check if product already in cart
$stmt = $conn->prepare("SELECT quantity FROM cart WHERE customer_id = ? AND product_id = ? LIMIT 1");
$stmt->bind_param('ss', $customer_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['status' => 'exists', 'message' => 'Item is already in your cart.']);
    exit();
}

// ✅ Insert new row into cart with default quantity = 1
$stmt = $conn->prepare("INSERT INTO cart (customer_id, product_id, quantity) VALUES (?, ?, 1)");
$stmt->bind_param('ss', $customer_id, $product_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Added to cart!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to add item to cart.']);
}
