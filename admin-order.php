<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    echo "<p class='text-red-600 text-center'>Access Denied</p>";
    exit;
}

$result = $conn->query("
    SELECT order_id, customer_id, total_amount, status, payment_status, created_at
    FROM orders
    ORDER BY created_at DESC
");
?>

<h2 class="text-2xl font-bold text-gray-800 mb-4">Orders</h2>

<?php if ($result->num_rows > 0): ?>
<div class="overflow-x-auto">
  <table class="min-w-full border border-gray-200 bg-white rounded-lg shadow-sm">
    <thead class="bg-gray-100">
      <tr>
        <th class="py-2 px-3 text-left">Order ID</th>
        <th class="py-2 px-3 text-left">Customer</th>
        <th class="py-2 px-3 text-center">Total</th>
        <th class="py-2 px-3 text-center">Status</th>
        <th class="py-2 px-3 text-center">Payment</th>
        <th class="py-2 px-3 text-center">Date</th>
        <th class="py-2 px-3 text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($order = $result->fetch_assoc()): ?>
      <tr class="border-t hover:bg-gray-50">
        <td class="py-2 px-3"><?= htmlspecialchars($order['order_id']); ?></td>
        <td class="py-2 px-3"><?= htmlspecialchars($order['customer_id']); ?></td>
        <td class="py-2 px-3 text-center">₹<?= number_format($order['total_amount'], 2); ?></td>
        <td class="py-2 px-3 text-center"><?= ucfirst($order['status']); ?></td>
        <td class="py-2 px-3 text-center"><?= ucfirst($order['payment_status']); ?></td>
        <td class="py-2 px-3 text-center"><?= date("d M Y", strtotime($order['created_at'])); ?></td>
        <td class="py-2 px-3 text-center">
          <button 
            class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 view-order-btn"
            data-id="<?= htmlspecialchars($order['order_id']); ?>">
            View
          </button>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php else: ?>
<p class="text-gray-500 text-center mt-6">No orders found.</p>
<?php endif; ?>

<!-- Order Modal -->
<div id="orderModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
  <div class="bg-white rounded-2xl shadow-lg w-11/12 max-w-2xl p-6 relative">
    <button id="closeOrderModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl">&times;</button>
    <div id="orderModalBody" class="max-h-[70vh] overflow-y-auto"></div>
  </div>
</div>
