<?php
session_start();
include 'db_connection.php';

// Only allow logged-in artisans
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_role'] !== 'artisan') {
    echo '<p class="text-red-500">Access Denied</p>';
    exit;
}

$artisan_id = $_SESSION['user_id'];

// Only orders that are delivered
$sql = "
SELECT o.order_id, o.customer_id, o.total_amount, o.status, o.payment_status, o.created_at,
       o.address_line1, o.city, o.state, o.country, o.postal_code, o.phone
FROM orders o
JOIN order_items oi ON o.order_id = oi.order_id
JOIN products p ON oi.product_id = p.product_id
WHERE p.artisan_id = ? AND o.status = 'delivered'
GROUP BY o.order_id
ORDER BY o.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $artisan_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="overflow-x-auto">
  <h2 class="text-xl font-semibold text-gray-800 mb-4">Completed Orders</h2>

  <?php if ($result->num_rows > 0): ?>
    <table class="min-w-full bg-white shadow rounded-lg">
      <thead>
        <tr class="bg-amber-700 text-white">
          <th class="py-2 px-4 text-left">Order ID</th>
          <th class="py-2 px-4 text-left">Customer</th>
          <th class="py-2 px-4 text-left">Items</th>
          <th class="py-2 px-4 text-left">Total</th>
          <th class="py-2 px-4 text-left">Payment</th>
          <th class="py-2 px-4 text-left">Status</th>
          <th class="py-2 px-4 text-left">Placed On</th>
          <th class="py-2 px-4 text-left">Address</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <?php
          // Fetch products for this order
          $itemsStmt = $conn->prepare("
            SELECT p.name, oi.quantity, oi.price
            FROM order_items oi
            JOIN products p ON oi.product_id = p.product_id
            WHERE oi.order_id = ? AND p.artisan_id = ?
          ");
          $itemsStmt->bind_param("ss", $row['order_id'], $artisan_id);
          $itemsStmt->execute();
          $itemsResult = $itemsStmt->get_result();
          $itemsHtml = '';
          while ($item = $itemsResult->fetch_assoc()) {
              $itemsHtml .= "<div>{$item['name']} (x{$item['quantity']}) - ₹{$item['price']}</div>";
          }
        ?>
        <tr class="border-b hover:bg-gray-50">
          <td class="py-2 px-4 font-semibold"><?= htmlspecialchars($row['order_id']) ?></td>
          <td class="py-2 px-4"><?= htmlspecialchars($row['customer_id']) ?></td>
          <td class="py-2 px-4"><?= $itemsHtml ?></td>
          <td class="py-2 px-4 font-semibold">₹<?= number_format($row['total_amount'], 2) ?></td>
          <td class="py-2 px-4">
            <?php
              $paymentClass = match($row['payment_status']) {
                  'paid' => 'text-green-600',
                  'pending' => 'text-yellow-600',
                  'failed' => 'text-red-600',
                  default => 'text-gray-600'
              };
            ?>
            <span class="<?= $paymentClass ?> font-semibold"><?= ucfirst($row['payment_status']) ?></span>
          </td>
          <td class="py-2 px-4 text-green-700 font-semibold"><?= ucfirst($row['status']) ?></td>
          <td class="py-2 px-4"><?= date("d M Y, H:i", strtotime($row['created_at'])) ?></td>
          <td class="py-2 px-4 text-sm">
            <?= htmlspecialchars($row['address_line1']) ?><br>
            <?= htmlspecialchars($row['city']) ?>, <?= htmlspecialchars($row['state']) ?>, <?= htmlspecialchars($row['country']) ?> - <?= htmlspecialchars($row['postal_code']) ?><br>
            <?= htmlspecialchars($row['phone']) ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="text-gray-500 font-semibold">No completed orders yet.</p>
  <?php endif; ?>
</div>
