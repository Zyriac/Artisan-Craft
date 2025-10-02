<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    echo "<p class='text-center text-red-500 mt-10'>Please log in to view your cart.</p>";
    exit();
}

$customer_id = $_SESSION['user_id'];

$sql = "SELECT c.cart_id, c.product_id, c.quantity, p.name, p.price, p.main_image
        FROM cart c
        JOIN products p ON c.product_id = p.product_id
        WHERE c.customer_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p class='text-center text-gray-500 text-lg mt-10'>Your cart is empty.</p>";
    exit();
}
?>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php while ($row = $result->fetch_assoc()): ?>
    <div class="cart-item bg-white shadow-md rounded-xl p-5 flex flex-col items-center hover:shadow-xl transform hover:-translate-y-1 transition-all">
        
        <!-- Product Image -->
        <img src="<?= htmlspecialchars($row['main_image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" 
             class="h-40 w-40 object-cover rounded-md mb-4">

        <!-- Product Name -->
        <h3 class="text-sm font-semibold text-gray-800 text-center mb-2 truncate w-full">
            <?= htmlspecialchars($row['name']) ?>
        </h3>

        <!-- Product Price -->
        <p class="text-gray-700 text-sm font-bold mb-3">₹<?= number_format($row['price'],2) ?></p>

        <!-- Quantity Input -->
        <div class="flex items-center mb-4 w-full justify-center">
            <label class="text-gray-500 text-xs mr-2">Qty:</label>
            <input type="number" min="1" value="<?= $row['quantity'] ?>" 
                   class="cart-quantity w-20 text-center border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-gray-400"
                   data-id="<?= htmlspecialchars($row['product_id']) ?>">
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-2 w-full">
            <button class="move-to-wishlist flex-1 bg-purple-500 hover:bg-purple-600 text-white text-xs px-3 py-2 rounded-lg shadow flex items-center justify-center transition"
                    data-id="<?= htmlspecialchars($row['product_id']) ?>">
                <i class="fas fa-heart mr-1 hidden sm:inline-block"></i> Wishlist
            </button>

            <button class="remove-from-cart flex-1 bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-2 rounded-lg shadow flex items-center justify-center transition"
                    data-id="<?= htmlspecialchars($row['product_id']) ?>">
                <i class="fas fa-trash mr-1 hidden sm:inline-block"></i> Remove
            </button>
        </div>

    </div>
    <?php endwhile; ?>
</div>

<!-- Single Checkout / Order Button -->
<div class="mt-6 text-center">
    <button id="checkout-btn" 
            class="bg-green-600 hover:bg-green-700 text-white text-sm px-6 py-3 rounded-lg shadow transition flex items-center justify-center mx-auto"
            onclick="loadContent('order.php')">
        <i class="fas fa-credit-card mr-2"></i> Complete Order
    </button>
</div>

