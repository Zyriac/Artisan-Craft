<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    echo "<p class='text-red-600 text-center'>Access Denied</p>";
    exit;
}

// --- Summary Data ---
// Total orders
$totalOrdersRes = $conn->query("SELECT COUNT(*) AS total_orders FROM orders");
$totalOrders = $totalOrdersRes->fetch_assoc()['total_orders'];

// Total revenue (paid orders only)
$totalRevenueRes = $conn->query("SELECT SUM(total_amount) AS revenue FROM orders WHERE payment_status='paid'");
$totalRevenue = $totalRevenueRes->fetch_assoc()['revenue'] ?? 0;

// Orders by status
$statusRes = $conn->query("SELECT status, COUNT(*) AS count FROM orders GROUP BY status");
$statusCounts = [];
while ($row = $statusRes->fetch_assoc()) {
    $statusCounts[$row['status']] = $row['count'];
}

// Top selling products
$topProductsRes = $conn->query("
    SELECT p.name, SUM(oi.quantity) AS sold_qty
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.product_id
    GROUP BY oi.product_id
    ORDER BY sold_qty DESC
    LIMIT 5
");

// Revenue by month (last 6 months)
$revenueMonthlyRes = $conn->query("
    SELECT DATE_FORMAT(created_at,'%Y-%m') AS month, SUM(total_amount) AS revenue
    FROM orders
    WHERE payment_status='paid'
    GROUP BY month
    ORDER BY month DESC
    LIMIT 6
");
$months = [];
$revenues = [];
while ($r = $revenueMonthlyRes->fetch_assoc()) {
    $months[] = $r['month'];
    $revenues[] = $r['revenue'];
}
?>

<h2 class="text-2xl font-bold text-gray-800 mb-4">Admin Reports</h2>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white shadow-lg rounded-lg p-6 flex flex-col items-center justify-center">
        <h3 class="text-gray-500 font-semibold mb-2">Total Orders</h3>
        <p class="text-3xl font-bold text-amber-700"><?= $totalOrders; ?></p>
    </div>
    <div class="bg-white shadow-lg rounded-lg p-6 flex flex-col items-center justify-center">
        <h3 class="text-gray-500 font-semibold mb-2">Total Revenue</h3>
        <p class="text-3xl font-bold text-green-600">₹<?= number_format($totalRevenue, 2); ?></p>
    </div>
    <div class="bg-white shadow-lg rounded-lg p-6">
        <h3 class="text-gray-500 font-semibold mb-2">Orders by Status</h3>
        <div class="flex flex-wrap gap-2">
            <?php foreach (['processing','delivered'] as $s): 
                $count = $statusCounts[$s] ?? 0;
                $color = match($s) {
                    'processing' => 'bg-blue-400',
                    'delivered' => 'bg-green-500',
                    default => 'bg-gray-400'
                };
            ?>
                <span class="inline-block px-3 py-1 rounded-full text-white font-semibold <?= $color; ?>">
                    <?= ucfirst($s); ?>: <?= $count; ?>
                </span>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Top Selling Products -->
<div class="bg-white shadow-lg rounded-lg p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-700 mb-4">Top Selling Products</h3>
    <?php if ($topProductsRes->num_rows > 0): ?>
        <table class="min-w-full border border-gray-200 rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-2 px-3 text-left">Product</th>
                    <th class="py-2 px-3 text-center">Quantity Sold</th>
                </tr>
            </thead>
            <tbody>
                <?php while($prod = $topProductsRes->fetch_assoc()): ?>
                    <tr class="border-t hover:bg-gray-50">
                        <td class="py-2 px-3"><?= htmlspecialchars($prod['name']); ?></td>
                        <td class="py-2 px-3 text-center font-semibold"><?= $prod['sold_qty']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-gray-500">No product sales yet.</p>
    <?php endif; ?>
</div>

<!-- Revenue by Month -->
<div class="bg-white shadow-lg rounded-lg p-6">
    <h3 class="text-lg font-semibold text-gray-700 mb-4">Revenue by Month (Last 6 Months)</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
        <?php foreach($months as $i => $month): ?>
            <div class="flex justify-between px-4 py-2 bg-gray-50 rounded shadow-sm">
                <span class="font-semibold"><?= $month; ?></span>
                <span class="font-bold text-green-600">₹<?= number_format($revenues[$i], 2); ?></span>
            </div>
        <?php endforeach; ?>
        <?php if(empty($months)): ?>
            <p class="text-gray-500 col-span-2">No revenue data available.</p>
        <?php endif; ?>
    </div>
</div>
