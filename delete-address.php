<?php
session_start();
include 'db_connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','message'=>'Please login']);
    exit;
}

$customerId = $_SESSION['user_id']; // string
$addressId  = isset($_POST['id']) ? (int)$_POST['id'] : 0; // always int

if (!$addressId) {
    echo json_encode(['status'=>'error','message'=>'Address ID missing']);
    exit;
}

// Bind properly: INT for address_id, STRING for customer_id
$stmt = $conn->prepare("DELETE FROM address WHERE address_id=? AND customer_id=?");
$stmt->bind_param('is', $addressId, $customerId);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(['status'=>'success','message'=>'Address deleted successfully']);
} else {
    echo json_encode(['status'=>'error','message'=>'Could not delete address']);
}

$stmt->close();
$conn->close();
