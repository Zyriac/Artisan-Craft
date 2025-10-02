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
$artisanEmail = $_SESSION['user_email'];

// Fetch speciality from crafts table
$speciality = $conn->query("
    SELECT c.name 
    FROM artisans a
    JOIN crafts c ON a.craft_id = c.id
    WHERE a.id='$artisanId'
")->fetch_assoc()['name'];

// --- Orders Summary ---
// Completed Orders
$completedOrders  = $conn->query("
    SELECT COUNT(DISTINCT o.order_id) AS cnt
    FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN products p ON oi.product_id = p.product_id
    WHERE p.artisan_id = '$artisanId' AND o.status = 'delivered'
")->fetch_assoc()['cnt'];

// Ongoing Orders
$ongoingOrders    = $conn->query("
    SELECT COUNT(DISTINCT o.order_id) AS cnt
    FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN products p ON oi.product_id = p.product_id
    WHERE p.artisan_id = '$artisanId' AND o.status IN ('pending','processing','shipped')
")->fetch_assoc()['cnt'];

// --- Products Summary ---
$totalProducts = $conn->query("
    SELECT COUNT(*) AS cnt 
    FROM products 
    WHERE artisan_id='$artisanId' AND status='approved'
")->fetch_assoc()['cnt'];

$pendingProducts = $conn->query("
    SELECT COUNT(*) AS cnt 
    FROM products 
    WHERE artisan_id='$artisanId' AND status='pending'
")->fetch_assoc()['cnt'];

// --- Recent Products ---
$recentProducts = $conn->query("
    SELECT product_id, name, description 
    FROM products 
    WHERE artisan_id='$artisanId' AND status='approved'
    ORDER BY product_id DESC 
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Artisan Dashboard Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">

  <h1 class="text-3xl font-bold text-gray-800 mb-6">Welcome, <?php echo htmlspecialchars($artisanName); ?></h1>

  <!-- Row 1: Artisan Info -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <!-- Artisan ID -->
    <div class="flex items-center bg-amber-50 rounded-lg p-4 shadow-sm">
      <i class="fas fa-id-badge text-amber-600 text-2xl mr-3"></i>
      <div class="min-w-0">
        <p class="text-gray-500 text-xs uppercase font-semibold">ID</p>
        <p class="font-semibold text-gray-800 truncate"><?php echo htmlspecialchars($artisanId); ?></p>
      </div>
    </div>
    <!-- Name -->
    <div class="flex items-center bg-green-50 rounded-lg p-4 shadow-sm">
      <i class="fas fa-user text-green-600 text-2xl mr-3"></i>
      <div class="min-w-0">
        <p class="text-gray-500 text-xs uppercase font-semibold">Name</p>
        <p class="font-semibold text-gray-800 truncate"><?php echo htmlspecialchars($artisanName); ?></p>
      </div>
    </div>
    <!-- Email -->
    <div class="flex items-center bg-blue-50 rounded-lg p-4 shadow-sm">
      <i class="fas fa-envelope text-blue-600 text-2xl mr-3"></i>
      <div class="min-w-0">
        <p class="text-gray-500 text-xs uppercase font-semibold">Email</p>
        <p class="font-semibold text-gray-800 truncate" title="<?php echo htmlspecialchars($artisanEmail); ?>">
          <?php echo htmlspecialchars($artisanEmail); ?>
        </p>
      </div>
    </div>
    <!-- Speciality -->
    <div class="flex items-center bg-purple-50 rounded-lg p-4 shadow-sm">
      <i class="fas fa-gem text-purple-600 text-2xl mr-3"></i>
      <div class="min-w-0">
        <p class="text-gray-500 text-xs uppercase font-semibold">Speciality</p>
        <p class="font-semibold text-gray-800 truncate"><?php echo htmlspecialchars($speciality); ?></p>
      </div>
    </div>
  </div>

  <!-- Row 2: Orders Summary Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
    <!-- Ongoing Orders -->
    <div class="flex items-center bg-yellow-50 rounded-lg p-6 shadow-sm hover:shadow-md transition transform hover:scale-105">
      <div class="bg-yellow-100 p-4 rounded-full flex items-center justify-center">
        <i class="fas fa-spinner text-yellow-600 text-2xl"></i>
      </div>
      <div class="ml-4 min-w-0">
        <p class="text-gray-400 uppercase text-xs font-semibold">Ongoing Orders</p>
        <p class="text-2xl font-bold text-yellow-700"><?php echo $ongoingOrders; ?></p>
      </div>
    </div>

    <!-- Completed Orders -->
    <div class="flex items-center bg-green-50 rounded-lg p-6 shadow-sm hover:shadow-md transition transform hover:scale-105">
      <div class="bg-green-100 p-4 rounded-full flex items-center justify-center">
        <i class="fas fa-check-circle text-green-600 text-2xl"></i>
      </div>
      <div class="ml-4 min-w-0">
        <p class="text-gray-400 uppercase text-xs font-semibold">Completed Orders</p>
        <p class="text-2xl font-bold text-green-700"><?php echo $completedOrders; ?></p>
      </div>
    </div>
  </div>

  <!-- Row 3: Products Summary Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
    <!-- Total Products -->
    <div class="flex items-center bg-amber-50 rounded-lg p-6 shadow-sm hover:shadow-md transition transform hover:scale-105">
      <div class="bg-amber-100 p-4 rounded-full flex items-center justify-center">
        <i class="fas fa-box text-amber-600 text-2xl"></i>
      </div>
      <div class="ml-4 min-w-0">
        <p class="text-gray-400 uppercase text-xs font-semibold">Approved Products</p>
        <p class="text-2xl font-bold text-amber-700"><?php echo $totalProducts; ?></p>
      </div>
    </div>

    <!-- Pending Products -->
    <div class="flex items-center bg-red-50 rounded-lg p-6 shadow-sm hover:shadow-md transition transform hover:scale-105">
      <div class="bg-red-100 p-4 rounded-full flex items-center justify-center">
        <i class="fas fa-hourglass-half text-red-600 text-2xl"></i>
      </div>
      <div class="ml-4 min-w-0">
        <p class="text-gray-400 uppercase text-xs font-semibold">Pending Products</p>
        <p class="text-2xl font-bold text-red-700"><?php echo $pendingProducts; ?></p>
      </div>
    </div>
  </div>

  <!-- Row 4: Recent Products -->
  <div class="bg-white shadow-lg rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4 text-gray-700">Recent Products</h2>
    <ul class="space-y-2">
      <?php while($product = $recentProducts->fetch_assoc()): ?>
        <li class="border-b pb-2">
          <p class="font-medium"><?php echo htmlspecialchars($product['name']); ?></p>
          <p class="text-sm text-gray-500"><?php echo htmlspecialchars($product['description']); ?></p>
          <p class="text-sm text-gray-400">ID: <?php echo htmlspecialchars($product['product_id']); ?></p>
        </li>
      <?php endwhile; ?>
      <?php if($recentProducts->num_rows == 0): ?>
        <li class="text-gray-500">No products added yet.</li>
      <?php endif; ?>
    </ul>
  </div>

</body>
</html>
