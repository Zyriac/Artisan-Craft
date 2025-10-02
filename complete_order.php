<?php
session_start();
include 'db_connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_role'] !== 'artisan') {
    echo json_encode(['status' => 'error', 'message' => 'Access denied']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$order_id = $data['order_id'] ?? '';
$artisan_id = $_SESSION['user_id'];

if (!$order_id) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid order ID']);
    exit;
}

// Verify the order belongs to this artisan
$sql = "
SELECT o.order_id
FROM orders o
JOIN order_items oi ON o.order_id = oi.order_id
JOIN products p ON oi.product_id = p.product_id
WHERE o.order_id = ? AND p.artisan_id = ?
LIMIT 1
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $order_id, $artisan_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Order not found for this artisan']);
    exit;
}

// Update order status to delivered
$update = $conn->prepare("UPDATE orders SET status='delivered' WHERE order_id=?");
$update->bind_param("s", $order_id);
if ($update->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Order marked as completed']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to update order']);
}
