<?php
session_start();

// --- Database Connection ---
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'artisancraft';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

// --- Artisan Info ---
$artisanId    = $_SESSION['user_id'];
$artisanName  = $_SESSION['user_name'];

// --- Fetch products for this artisan ---
$recentProducts = $conn->query("
    SELECT product_id, name, description, price, stock_quantity, status, created_at
    FROM products
    WHERE artisan_id='$artisanId'
    ORDER BY product_id DESC
    LIMIT 20
");

if (!$recentProducts) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Products</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">

  <h1 class="text-3xl font-bold text-gray-800 mb-6">Your Products, <?php echo htmlspecialchars($artisanName); ?></h1>

  <!-- Products Panel -->
  <div class="bg-white shadow-lg rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4 text-gray-700 flex items-center">
      <i class="fas fa-box-open text-amber-700 mr-2"></i> Products
    </h2>
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Created</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <?php while($product = $recentProducts->fetch_assoc()): ?>
          <tr>
            <td class="px-4 py-2 whitespace-nowrap"><?php echo htmlspecialchars($product['product_id']); ?></td>
            <td class="px-4 py-2 whitespace-nowrap"><?php echo htmlspecialchars($product['name']); ?></td>
            <td class="px-4 py-2 whitespace-nowrap">
              <?php 
                $status = $product['status'];
                $color = $status === 'approved' ? 'green' : ($status === 'pending' ? 'yellow' : 'red');
              ?>
              <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-<?php echo $color; ?>-100 text-<?php echo $color; ?>-800">
                <?php echo ucfirst($status); ?>
              </span>
            </td>
            <td class="px-4 py-2 whitespace-nowrap">₹<?php echo htmlspecialchars($product['price']); ?></td>
            <td class="px-4 py-2 whitespace-nowrap"><?php echo htmlspecialchars($product['stock_quantity']); ?></td>
            <td class="px-4 py-2 whitespace-nowrap"><?php echo htmlspecialchars($product['created_at']); ?></td>
          </tr>
          <?php endwhile; ?>
          <?php if($recentProducts->num_rows == 0): ?>
          <tr>
            <td class="px-4 py-2 text-gray-500 text-center" colspan="6">No products added yet.</td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
