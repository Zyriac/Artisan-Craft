<?php
session_start();
include 'db_connection.php'; // same folder

// Protect page: only admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    echo "<p class='text-red-500'>Access denied. Please log in as admin.</p>";
    exit();
}

// Fetch approved products
$sql = "SELECT product_id, name, description, price, stock_quantity, artisan_id, created_at 
        FROM products 
        WHERE status='approved' 
        ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<div class="overflow-x-auto">
<?php if ($result && $result->num_rows > 0): ?>
<table class="min-w-full bg-white border border-gray-200 shadow-sm rounded-lg">
    <thead class="bg-amber-700 text-white">
        <tr>
            <th class="px-4 py-2 text-left">Name</th>
            <th class="px-4 py-2 text-left">Price</th>
            <th class="px-4 py-2 text-left">Stock</th>
            <th class="px-4 py-2 text-left">Artisan ID</th>
            <th class="px-4 py-2 text-left">Created At</th>
            <th class="px-4 py-2 text-left">Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr class="border-b hover:bg-gray-50">
            <td class="px-4 py-2"><?php echo htmlspecialchars($row['name']); ?></td>
            <td class="px-4 py-2">₹<?php echo number_format($row['price'],2); ?></td>
            <td class="px-4 py-2 <?php echo ($row['stock_quantity'] <=5) ? 'text-red-600 font-bold' : ''; ?>">
                <?php echo intval($row['stock_quantity']); ?>
            </td>
            <td class="px-4 py-2"><?php echo htmlspecialchars($row['artisan_id']); ?></td>
            <td class="px-4 py-2"><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
            <td class="px-4 py-2 flex space-x-2">
                <button onclick="editProduct('<?php echo $row['product_id']; ?>')" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                    Edit
                </button>
                <button onclick="deleteProduct('<?php echo $row['product_id']; ?>')" 
                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                    Delete
                </button>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
<p class="text-gray-500 italic mt-4">No approved products found.</p>
<?php endif; ?>
</div>

<!-- Edit Product Modal (Centered) -->
<div id="editProductModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
  <div class="bg-white rounded-lg shadow-lg w-96 p-6 relative">
    <!-- Close button -->
    <button id="closeModal" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800 text-2xl">&times;</button>

    <!-- Modal title -->
    <h2 class="text-xl font-bold mb-4">Edit Product</h2>

    <!-- Message box (will be injected dynamically) -->
    <div id="editProductMessage" class="mb-3 text-sm"></div>

    <!-- AJAX form content will load here -->
    <div id="modalContent"></div>
  </div>
</div>
