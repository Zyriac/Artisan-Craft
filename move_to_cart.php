<?php
session_start();
header('Content-Type: application/json');
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','message'=>'Please log in first.']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$product_id = $data['product_id'] ?? null;
$customer_id = $_SESSION['user_id'];

if (!$product_id) {
    echo json_encode(['status'=>'error','message'=>'Invalid product.']);
    exit();
}

// Check if already in cart
$stmt = $conn->prepare("SELECT cart_id FROM cart WHERE customer_id=? AND product_id=?");
$stmt->bind_param("ss", $customer_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Already in cart → just remove from wishlist
    $conn->query("DELETE FROM wishlist WHERE customer_id='$customer_id' AND product_id='$product_id'");
    echo json_encode(['status'=>'info','message'=>'Already in cart, removed from wishlist.']);
    exit();
}

// Insert into cart
$stmt = $conn->prepare("INSERT INTO cart (customer_id, product_id, quantity) VALUES (?,?,1)");
$stmt->bind_param("ss", $customer_id, $product_id);

if ($stmt->execute()) {
    // Remove from wishlist
    $conn->query("DELETE FROM wishlist WHERE customer_id='$customer_id' AND product_id='$product_id'");
    echo json_encode(['status'=>'success','message'=>'Moved to cart.']);
} else {
    echo json_encode(['status'=>'error','message'=>'Failed to move to cart.']);
}
