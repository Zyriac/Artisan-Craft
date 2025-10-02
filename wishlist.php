<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    echo "<p class='text-center text-red-500 mt-10'>Please log in to view your wishlist.</p>";
    exit();
}

$customer_id = $_SESSION['user_id'];

// Fetch wishlist items with product details
$sql = "SELECT w.product_id, p.name, p.price, p.main_image 
        FROM wishlist w 
        JOIN products p ON w.product_id = p.product_id
        WHERE w.customer_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p class='text-center text-gray-500 text-lg mt-10'>Your wishlist is empty.</p>";
    exit();
}
?>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="wishlist-item bg-white shadow rounded-xl p-4 flex flex-col items-center hover:shadow-lg transition">
            <img src="<?= htmlspecialchars($row['main_image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>"
                 class="h-32 w-32 object-cover rounded-md mb-3">
            
            <h3 class="text-sm font-semibold text-gray-800 text-center mb-1 truncate w-full">
                <?= htmlspecialchars($row['name']) ?>
            </h3>
            <p class="text-amber-700 text-sm font-bold mb-3">₹<?= number_format($row['price'], 2) ?></p>

            <div class="flex gap-2">
                <!-- Move to Cart Button -->
                <button class="move-to-cart bg-amber-700 hover:bg-amber-800 text-white text-xs px-3 py-2 rounded-lg shadow flex items-center transition"
                        data-id="<?= htmlspecialchars($row['product_id']) ?>">
                    <i class="fas fa-shopping-cart mr-1"></i> Cart
                </button>

                <!-- Remove from Wishlist Button -->
                <button class="remove-from-wishlist bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-2 rounded-lg shadow flex items-center transition"
                        data-id="<?= htmlspecialchars($row['product_id']) ?>">
                    <i class="fas fa-trash mr-1"></i> Remove
                </button>
            </div>
        </div>
    <?php endwhile; ?>
</div>
