<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    echo "<p class='text-red-600 text-center'>Access Denied</p>";
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<p class='text-red-600 text-center'>Invalid order ID.</p>";
    exit;
}

$order_id = $conn->real_escape_string($_GET['id']);

// Fetch order info with customer name
$orderResult = $conn->query("
    SELECT o.*, c.name AS customer_name
    FROM orders o
    LEFT JOIN customers c ON o.customer_id = c.id
    WHERE o.order_id = '$order_id'
");
if ($orderResult->num_rows === 0) {
    echo "<p class='text-red-600 text-center'>Order not found.</p>";
    exit;
}

$order = $orderResult->fetch_assoc();

// Fetch ordered products
$itemsResult = $conn->query("
    SELECT oi.*, p.name AS product_name
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = '$order_id'
");
?>

<div class="bg-gray-50 p-6 rounded-xl shadow-lg max-h-[75vh] overflow-y-auto">

    <h3 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-2">Order #<?= htmlspecialchars($order['order_id']); ?></h3>

    <!-- Customer & Order Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <p><span class="font-semibold">Customer:</span> <?= htmlspecialchars($order['customer_name'] ?? $order['customer_id']); ?></p>
            <p><span class="font-semibold">Phone:</span> <?= htmlspecialchars($order['phone']); ?></p>
            <p><span class="font-semibold">Shipping Address:</span> <br>
                <?= htmlspecialchars($order['address_line1']); ?>, 
                <?= htmlspecialchars($order['city']); ?>, 
                <?= htmlspecialchars($order['state']); ?>, 
                <?= htmlspecialchars($order['country']); ?> - 
                <?= htmlspecialchars($order['postal_code']); ?>
            </p>
        </div>
        <div>
            <p><span class="font-semibold">Status:</span> <?= ucfirst($order['status']); ?></p>
            <p><span class="font-semibold">Payment:</span> <?= ucfirst($order['payment_status']); ?></p>
            <p><span class="font-semibold">Total Amount:</span> <span class="text-green-600 font-bold">₹<?= number_format($order['total_amount'], 2); ?></span></p>
            <p><span class="font-semibold">Ordered At:</span> <?= date("d M Y H:i", strtotime($order['created_at'])); ?></p>
        </div>
    </div>

    <!-- Ordered Products -->
    <h4 class="text-xl font-semibold text-gray-700 mb-2 border-b pb-2">Products</h4>
    <?php if ($itemsResult->num_rows > 0): ?>
        <table class="min-w-full border border-gray-200 bg-white rounded-lg shadow-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-2 px-3 text-left">Product</th>
                    <th class="py-2 px-3 text-center">Quantity</th>
                    <th class="py-2 px-3 text-center">Price</th>
                    <th class="py-2 px-3 text-center">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $itemsResult->fetch_assoc()): ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="py-2 px-3 font-medium"><?= htmlspecialchars($item['product_name']); ?></td>
                    <td class="py-2 px-3 text-center"><?= $item['quantity']; ?></td>
                    <td class="py-2 px-3 text-center">₹<?= number_format($item['price'], 2); ?></td>
                    <td class="py-2 px-3 text-center font-semibold">₹<?= number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-gray-500 mt-2">No products found in this order.</p>
    <?php endif; ?>
</div>
