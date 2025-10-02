<?php
session_start();
include 'db_connection.php'; // same folder

// Protect page: only admin
if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    echo "<p class='text-red-500'>Access denied.</p>";
    exit();
}

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<p class='text-red-500'>Product ID is missing.</p>";
    exit();
}

$product_id = $_GET['id'];

// Fetch product details
$stmt = $conn->prepare("SELECT product_id, name, description, price, stock_quantity FROM products WHERE product_id = ?");
$stmt->bind_param("s", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p class='text-red-500'>Product not found.</p>";
    exit();
}

$product = $result->fetch_assoc();
?>

<form id="editProductForm">
    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['product_id']); ?>">

    <label class="block mb-2 font-semibold">Product Name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" 
           class="w-full border px-3 py-2 mb-3 rounded">

    <label class="block mb-2 font-semibold">Description:</label>
    <textarea name="description" rows="3" class="w-full border px-3 py-2 mb-3 rounded"><?php echo htmlspecialchars($product['description']); ?></textarea>

    <label class="block mb-2 font-semibold">Price:</label>
    <input type="number" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" 
           step="0.01" class="w-full border px-3 py-2 mb-3 rounded">

    <label class="block mb-2 font-semibold">Stock Quantity:</label>
    <input type="number" name="stock_quantity" value="<?php echo intval($product['stock_quantity']); ?>" 
           class="w-full border px-3 py-2 mb-3 rounded">

    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
        Update Product
    </button>
</form>
