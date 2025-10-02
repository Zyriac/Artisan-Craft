<?php
session_start();
include 'db_connection.php';

// Protect the page
if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    header('Location: customerDash.php');
    exit();
}

$customer_id = $_SESSION['user_id'];
$order_id = $_GET['order_id']; // keep as string

// Fetch order details
$orderSql = "SELECT * FROM orders WHERE order_id=? AND customer_id=?";
$stmt = $conn->prepare($orderSql);
$stmt->bind_param('ss', $order_id, $customer_id); // string types
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo "<p class='text-center text-red-500 mt-10'>Order not found.</p>";
    exit();
}

// Fetch order items with current stock
$itemSql = "SELECT oi.*, p.name as product_name, p.main_image, p.stock_quantity 
            FROM order_items oi
            JOIN products p ON oi.product_id = p.product_id
            WHERE oi.order_id=?";
$stmt = $conn->prepare($itemSql);
$stmt->bind_param('s', $order_id); // string
$stmt->execute();
$order_items = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Successful - ArtisanCraft</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a2a4d9d1b5.js" crossorigin="anonymous"></script>
    <meta http-equiv="refresh" content="5;url=customerDash.php">
</head>
<body class="bg-gray-100">
<div class="min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4 bg-white rounded-2xl shadow-lg p-6">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                <i class="fas fa-check text-green-600 text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Payment Successful!</h1>
            <p class="text-gray-600">Thank you for your purchase. Redirecting to your dashboard...</p>
        </div>

        <div class="mb-4">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Order Details</h2>
            <p>Order ID: <?= htmlspecialchars($order['order_id']) ?></p>
            <p>Total Amount: ₹<?= number_format($order['total_amount'], 2) ?></p>
            <p>Status: <?= ucfirst($order['status']) ?></p>
            <p>Payment: <?= ucfirst($order['payment_status']) ?></p>
        </div>

        <div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">Items</h3>
            <?php while ($item = $order_items->fetch_assoc()): ?>
                <div class="flex items-center space-x-4 border-b pb-2 mb-2">
                    <?php if ($item['main_image']): ?>
                        <img src="<?= htmlspecialchars($item['main_image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>" class="w-16 h-16 object-cover rounded">
                    <?php endif; ?>
                    <div>
                        <p class="font-medium"><?= htmlspecialchars($item['product_name']) ?></p>
                        <p>Qty: <?= $item['quantity'] ?> | ₹<?= number_format($item['price'], 2) ?></p>
                        <p class="text-sm text-gray-500">Remaining Stock: <?= $item['stock_quantity'] ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>
</body>
</html>
