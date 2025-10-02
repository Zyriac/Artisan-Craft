<?php
session_start();
header('Content-Type: application/json');
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['count' => 0]);
    exit();
}

$customer_id = $_SESSION['user_id'];

// Count total items in cart
$stmt = $conn->prepare("SELECT SUM(quantity) AS count FROM cart WHERE customer_id=?");
$stmt->bind_param('s', $customer_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

echo json_encode(['count' => (int)($result['count'] ?? 0)]);
