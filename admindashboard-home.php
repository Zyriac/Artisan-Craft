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

// --- Quick Stats Queries ---
$totalCustomers   = $conn->query("SELECT COUNT(*) AS cnt FROM customers")->fetch_assoc()['cnt'] ?? 0;
$totalArtisans = $conn->query("SELECT COUNT(*) AS cnt FROM artisans WHERE approved = 1")->fetch_assoc()['cnt'] ?? 0;
$totalAdmins      = $conn->query("SELECT COUNT(*) AS cnt FROM admins")->fetch_assoc()['cnt'] ?? 0;

// Pending counts
$pendingArtisans  = $conn->query("SELECT COUNT(*) AS cnt FROM artisans WHERE approved = 0")->fetch_assoc()['cnt'] ?? 0;
$pendingProducts  = $conn->query("SELECT COUNT(*) AS cnt FROM products WHERE status = 'pending'")->fetch_assoc()['cnt'] ?? 0;

// --- Recent Registrations ---
$recentArtisans = $conn->query("SELECT id, name FROM artisans WHERE approved = 1 ORDER BY id DESC LIMIT 5");

$recentCustomers  = $conn->query("SELECT id, name FROM customers ORDER BY id DESC LIMIT 5");

// --- Admin Info ---
$adminName  = $_SESSION['user_name'];
$adminEmail = $_SESSION['user_email'];
$adminId    = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body class="bg-gray-100 p-6">

  <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard Overview</h1>

  <!-- Row 1: Total Users -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white shadow-lg rounded-lg p-6 flex items-center space-x-4">
      <div class="bg-amber-100 p-4 rounded-full">
        <i class="fas fa-users text-amber-600 text-2xl"></i>
      </div>
      <div>
        <p class="text-gray-500 font-semibold">Customers</p>
        <p class="text-2xl font-bold text-amber-700"><?php echo $totalCustomers; ?></p>
      </div>
    </div>

    <div class="bg-white shadow-lg rounded-lg p-6 flex items-center space-x-4">
      <div class="bg-green-100 p-4 rounded-full">
        <i class="fas fa-hammer text-green-600 text-2xl"></i>
      </div>
      <div>
        <p class="text-gray-500 font-semibold">Artisans</p>
        <p class="text-2xl font-bold text-green-700"><?php echo $totalArtisans; ?></p>
      </div>
    </div>

    <div class="bg-white shadow-lg rounded-lg p-6 flex items-center space-x-4">
      <div class="bg-blue-100 p-4 rounded-full">
        <i class="fas fa-user-shield text-blue-600 text-2xl"></i>
      </div>
      <div>
        <p class="text-gray-500 font-semibold">Admins</p>
        <p class="text-2xl font-bold text-blue-700"><?php echo $totalAdmins; ?></p>
      </div>
    </div>
  </div>

  <!-- Row 2: Pending Approvals -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <!-- Pending Artisans -->
    <div class="bg-white shadow-lg rounded-lg p-6 flex items-center space-x-4">
      <div class="bg-red-100 p-4 rounded-full flex items-center justify-center">
        <i class="fas fa-tools text-red-600 text-2xl"></i>
      </div>
      <div>
        <p class="text-gray-500 font-medium uppercase tracking-wide">Pending Artisan Approvals</p>
        <p class="text-3xl font-bold text-red-700"><?php echo $pendingArtisans; ?></p>
        <p class="text-sm text-gray-500 mt-1">Artisans awaiting approval</p>
      </div>
    </div>

    <!-- Pending Products -->
    <div class="bg-white shadow-lg rounded-lg p-6 flex items-center space-x-4">
      <div class="bg-yellow-100 p-4 rounded-full flex items-center justify-center">
        <i class="fas fa-box-open text-yellow-600 text-2xl"></i>
      </div>
      <div>
        <p class="text-gray-500 font-medium uppercase tracking-wide">Pending Product Approvals</p>
        <p class="text-3xl font-bold text-yellow-700"><?php echo $pendingProducts; ?></p>
        <p class="text-sm text-gray-500 mt-1">Products awaiting approval</p>
      </div>
    </div>
  </div>

  <!-- Row 3: Recent Registrations -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white shadow rounded-lg p-6">
      <h2 class="text-xl font-semibold mb-4 text-gray-700">Recent Artisans</h2>
      <ul class="space-y-2">
        <?php while($a = $recentArtisans->fetch_assoc()): ?>
          <li class="border-b pb-2 flex justify-between">
            <span class="font-medium"><?php echo htmlspecialchars($a['name']); ?></span>
            <span class="text-sm text-gray-500"><?php echo $a['id']; ?></span>
          </li>
        <?php endwhile; ?>
      </ul>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
      <h2 class="text-xl font-semibold mb-4 text-gray-700">Recent Customers</h2>
      <ul class="space-y-2">
        <?php while($c = $recentCustomers->fetch_assoc()): ?>
          <li class="border-b pb-2 flex justify-between">
            <span class="font-medium"><?php echo htmlspecialchars($c['name']); ?></span>
            <span class="text-sm text-gray-500"><?php echo $c['id']; ?></span>
          </li>
        <?php endwhile; ?>
      </ul>
    </div>
  </div>

  <!-- Row 4: Admin Info -->
  <div class="bg-white shadow-lg rounded-lg p-6">
    <h2 class="text-2xl font-semibold mb-6 text-gray-700 flex items-center">
      <i class="fas fa-user-shield text-amber-700 mr-3"></i> Admin Information
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
      <div class="flex items-center bg-amber-50 rounded-lg p-4 shadow-sm">
        <i class="fas fa-id-badge text-amber-600 text-2xl mr-3"></i>
        <div>
          <p class="text-gray-500 text-sm">ID</p>
          <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($adminId); ?></p>
        </div>
      </div>
      <div class="flex items-center bg-amber-50 rounded-lg p-4 shadow-sm">
        <i class="fas fa-user text-amber-600 text-2xl mr-3"></i>
        <div>
          <p class="text-gray-500 text-sm">Name</p>
          <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($adminName); ?></p>
        </div>
      </div>
      <div class="flex items-center bg-amber-50 rounded-lg p-4 shadow-sm">
        <i class="fas fa-envelope text-amber-600 text-2xl mr-3"></i>
        <div>
          <p class="text-gray-500 text-sm">Email</p>
          <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($adminEmail); ?></p>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
