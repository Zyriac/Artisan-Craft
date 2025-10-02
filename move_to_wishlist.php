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

if(!$product_id){
    echo json_encode(['status'=>'error','message'=>'Invalid product.']);
    exit();
}

// Check if already in wishlist
$stmt = $conn->prepare("SELECT * FROM wishlist WHERE customer_id=? AND product_id=?");
$stmt->bind_param("ss",$customer_id,$product_id);
$stmt->execute();
if($stmt->get_result()->num_rows > 0){
    echo json_encode(['status'=>'error','message'=>'Already in wishlist.']);
    exit();
}

// Insert into wishlist
$stmt = $conn->prepare("INSERT INTO wishlist(customer_id,product_id) VALUES(?,?)");
$stmt->bind_param("ss",$customer_id,$product_id);
if($stmt->execute()){
    // Remove from cart
    $stmt = $conn->prepare("DELETE FROM cart WHERE customer_id=? AND product_id=?");
    $stmt->bind_param("ss",$customer_id,$product_id);
    $stmt->execute();

    echo json_encode(['status'=>'success','message'=>'Moved to wishlist.']);
} else {
    echo json_encode(['status'=>'error','message'=>'Failed to move product.']);
}
?>
