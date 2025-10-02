<?php
session_start();

// Protect page: only logged-in customers
if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'customer') {
    header("Location: Login2.html");
    exit;
}

// Store user info
$userName  = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
$userRole  = ucfirst($_SESSION['user_role']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ArtisanCraft Customer Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    /* Sidebar */
    .sidebar { transition: all 0.3s; background-color: #a23120; color: white; }
    .sidebar-minimized { width: 80px !important; }
    .sidebar-minimized .nav-text, .sidebar-minimized .logo-text { display: none; }
    .sidebar-minimized .nav-item { justify-content: center; }

    /* Content */
    .content { transition: margin-left 0.3s; }
    .content-expanded { margin-left: 80px; }

    /* Sidebar toggle button */
    #sidebarToggle { transition: transform 0.3s ease; z-index: 999; background-color: #78350f; }
    #sidebarToggle:hover { background-color: #a23120; }
    #sidebarToggle i { transition: transform 0.3s ease; }

    /* Navigation items */
    .nav-item.active { background-color: #78350f; }
    .nav-item { transition: background-color 0.2s; }

    /* Header */
    header { box-shadow: 0 1px 3px rgba(0,0,0,0.1); z-index: 10; }

    main { overflow: auto; padding: 1.5rem; color: #6b7280; }

    .text-xs { font-size: 0.75rem; }
    .text-gray-500 { color: #6b7280; }
    .text-gray-800 { color: #1f2937; }
    .text-2xl { font-size: 1.5rem; }
    .text-xl { font-size: 1.25rem; }
    .font-semibold { font-weight: 600; }
    .font-bold { font-weight: 700; }
    .italic { font-style: italic; }
  </style>
</head>
<body class="bg-gray-100">
  <div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <div class="sidebar bg-amber-800 text-white w-64 fixed h-full flex flex-col justify-between relative">
      <div class="p-4 flex items-center border-b border-amber-700">
        <img src="transparentwhite.png" alt="Logo" class="mr-3 h-10">
        <span class="logo-text text-xl font-bold">ArtisanCraft</span>
      </div>

      <nav class="flex-1 mt-6">
        <ul>
          <li class="mb-2">
            <a href="#" data-url="products.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-[#78350f] rounded-r-lg">
              <i class="fas fa-box-open mr-3"></i><span class="nav-text">Products</span>
            </a>
          </li>
          <li class="mb-2">
            <a href="#" data-url="order.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-[#78350f] rounded-r-lg">
              <i class="fas fa-shopping-cart mr-3"></i><span class="nav-text">Orders</span>
            </a>
          </li>
          <li class="mb-2">
             <a href="#" data-url="cart.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-[#78350f] rounded-r-lg relative">
             <i class="fas fa-shopping-cart mr-3"></i><span class="nav-text">Cart</span>
            <span id="cart-count" class="bg-[#D97706] text-white text-xs font-bold rounded-full px-2 py-0.5 shadow-md border border-white absolute top-1/2 right-2 transform -translate-y-1/2">0</span>
            </a>
        </li>
          <li class="mb-2">
            <a href="#" data-url="wishlist.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-[#78350f] rounded-r-lg relative">
              <i class="fas fa-heart mr-3"></i><span class="nav-text">Wishlist</span>
              <span id="wishlist-count" class="bg-[#D97706] text-white text-xs font-bold rounded-full px-2 py-0.5 shadow-md border border-white absolute top-1/2 right-2 transform -translate-y-1/2">0</span>
            </a>
          </li>
          <li class="mb-2">
            <a href="#" data-url="customer-profile.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-[#78350f] rounded-r-lg">
              <i class="fas fa-user-circle mr-3"></i><span class="nav-text">Profile</span>
            </a>
          </li>
          <li class="mb-2">
            <a href="#" data-url="customer-update.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-[#78350f] rounded-r-lg">
              <i class="fas fa-user-edit mr-3"></i><span class="nav-text">Update Info</span>
            </a>
          </li>
        </ul>
      </nav>

      <!-- Sidebar Toggle -->
      <button id="sidebarToggle" class="absolute right-0 top-1/2 transform -translate-y-1/2 bg-[#78350f] hover:bg-[#a23120] text-white p-2 rounded-full shadow-lg -mr-3">
        <i class="fas fa-chevron-left text-lg transition-transform duration-300"></i>
      </button>

      <!-- Logout -->
      <div class="p-4 border-t border-[#78350f]">
        <a href="logout.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-[#78350f] rounded-lg">
          <i class="fas fa-sign-out-alt mr-3"></i><span class="nav-text">Logout</span>
        </a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="content flex-1 flex flex-col ml-16">
      <header class="bg-white shadow-sm z-10">
        <div class="flex justify-between items-center px-6 py-4">
          <h1 class="text-2xl font-semibold text-gray-800">Customer Dashboard</h1>
          <div class="flex items-center">
            <i class="fas fa-user-circle text-[#a23120] text-2xl mr-3"></i>
            <div>
              <p class="text-xs text-gray-500"><?= htmlspecialchars($userEmail) ?></p>
              <p class="text-xs text-[#a23120] font-bold italic"><?= strtoupper($userRole) ?></p>
            </div>
          </div>
        </div>
      </header>

      <main class="flex-1 overflow-auto p-6">
        <div id="mainContent" class="text-gray-500">Loading...</div>
      </main>
    </div>
  </div>

  <!-- Link external JS -->
  <script src="dashboard.js"></script>
  <?php
$pageToLoad = $_GET['page'] ?? ''; // empty means default dashboard content
?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const page = "<?= $pageToLoad ?>";
    if (page) {
        // Call your existing AJAX loader function
        loadContent(page); // Make sure loadContent(url) exists in dashboard.js
    }
});
</script>

</body>
</html>
