<?php
session_start();
header('Content-Type: application/json');
include 'db_connection.php'; // your DB connection

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','message'=>'Please log in to add items to wishlist.']);
    exit();
}

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);
$product_id = $input['product_id'] ?? null;

if (!$product_id) {
    echo json_encode(['status'=>'error','message'=>'No product selected.']);
    exit();
}

$customer_id = $_SESSION['user_id'];

// Check if already in wishlist
$stmt = $conn->prepare("SELECT wishlist_id FROM wishlist WHERE customer_id=? AND product_id=? LIMIT 1");
$stmt->bind_param('ss', $customer_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['status'=>'error','message'=>'Already in wishlist.']);
    exit();
}

// Insert into wishlist
$stmt = $conn->prepare("INSERT INTO wishlist (customer_id, product_id) VALUES (?,?)");
$stmt->bind_param('ss', $customer_id, $product_id);
$stmt->execute();

echo json_encode(['status'=>'success','message'=>'Added to wishlist!']);
