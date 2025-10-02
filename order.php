<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    echo "<p class='text-center text-red-500 mt-10'>Please log in to view your orders.</p>";
    exit();
}

$customer_id = $_SESSION['user_id'];

/* -------------------- CURRENT ORDER -------------------- */
$sql = "SELECT c.cart_id, c.product_id, c.quantity, p.name, p.price, p.main_image
        FROM cart c
        JOIN products p ON c.product_id = p.product_id
        WHERE c.customer_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $customer_id);
$stmt->execute();
$currentOrder = $stmt->get_result();
?>

<div id="order-page" class="p-4">
    <!-- Current Order Section -->
    <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-shopping-bag text-amber-700"></i> Current Order
    </h2>

    <?php if ($currentOrder->num_rows === 0): ?>
        <p class="text-center text-gray-500">Your cart is empty.</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg shadow-md">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="py-2 px-4 text-left">Product</th>
                        <th class="py-2 px-4 text-left">Price</th>
                        <th class="py-2 px-4 text-left">Quantity</th>
                        <th class="py-2 px-4 text-left">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    while ($row = $currentOrder->fetch_assoc()): 
                        $subtotal = $row['price'] * $row['quantity'];
                        $total += $subtotal;
                    ?>
                        <tr class="border-b">
                            <td class="py-2 px-4 flex items-center gap-3">
                                <img src="<?= htmlspecialchars($row['main_image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>"
                                     class="h-12 w-12 object-cover rounded">
                                <?= htmlspecialchars($row['name']) ?>
                            </td>
                            <td class="py-2 px-4">₹<?= number_format($row['price'], 2) ?></td>
                            <td class="py-2 px-4"><?= $row['quantity'] ?></td>
                            <td class="py-2 px-4">₹<?= number_format($subtotal, 2) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <p class="text-right text-lg font-bold mt-4">Total: ₹<?= number_format($total, 2) ?></p>

        <!-- Buttons -->
        <div class="flex justify-between mt-6">
            <button id="back-to-cart" onclick="loadContent('cart.php')" 
                    class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg shadow">
                <i class="fas fa-arrow-left mr-2"></i> Back to Cart
            </button>
            <button id="proceed-payment" 
        onclick="window.location.href='payment.php';" 
        class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg shadow">
    <i class="fas fa-credit-card mr-2"></i> Proceed to Payment
</button>

        </div>
    <?php endif; ?>

    <!-- Order History Section -->
    <h2 class="text-2xl font-bold text-gray-800 mt-10 mb-4 flex items-center gap-2">
        <i class="fas fa-history text-amber-700"></i> Order History
    </h2>

    <?php
    // Fetch past orders
    $historySql = "SELECT o.order_id, o.total_amount, o.created_at, o.status 
                   FROM orders o 
                   WHERE o.customer_id=? 
                   ORDER BY o.created_at DESC";
    $historyStmt = $conn->prepare($historySql);
    $historyStmt->bind_param('s', $customer_id);
    $historyStmt->execute();
    $history = $historyStmt->get_result();

    if ($history->num_rows === 0): ?>
        <p class="text-center text-gray-500">No past orders found.</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg shadow-md">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="py-2 px-4 text-left">Order ID</th>
                        <th class="py-2 px-4 text-left">Date</th>
                        <th class="py-2 px-4 text-left">Total</th>
                        <th class="py-2 px-4 text-left">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $history->fetch_assoc()): ?>
                        <tr class="border-b">
                            <td class="py-2 px-4">#<?= $order['order_id'] ?></td>
                            <td class="py-2 px-4"><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                            <td class="py-2 px-4">₹<?= number_format($order['total_amount'], 2) ?></td>
                            <td class="py-2 px-4"><?= ucfirst($order['status']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
