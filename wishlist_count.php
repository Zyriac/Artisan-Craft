<?php
session_start();
header('Content-Type: application/json');
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['count' => 0]);
    exit();
}

$customer_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT COUNT(*) AS count FROM wishlist WHERE customer_id=?");
$stmt->bind_param('s', $customer_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

echo json_encode(['count' => $result['count'] ?? 0]);
