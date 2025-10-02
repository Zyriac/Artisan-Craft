<?php
session_start();
include 'db_connection.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','message'=>'Please log in.']);
    exit();
}

$customer_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);
$product_id = $data['product_id'] ?? null;
$quantity = (int)($data['quantity'] ?? 1);

if (!$product_id || $quantity < 1) {
    echo json_encode(['status'=>'error','message'=>'Invalid input.']);
    exit();
}

$stmt = $conn->prepare("UPDATE cart SET quantity=? WHERE customer_id=? AND product_id=?");
$stmt->bind_param("iss", $quantity, $customer_id, $product_id);

if ($stmt->execute()) {
    echo json_encode(['status'=>'success','message'=>'Quantity updated.']);
} else {
    echo json_encode(['status'=>'error','message'=>'Failed to update quantity.']);
}
?>
