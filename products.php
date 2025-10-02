<?php
session_start();

// Protect page: only logged-in customers
if (!isset($_SESSION['user_id'])) {
    $msg = "Your creative journey starts here — sign in to continue.";
    header("Location: Login2.html?message=" . urlencode($msg) . "&redirect=" . urlencode("CustomerDash.php"));
    exit();
}

// --- Get Logged-in User Info ---
$userName  = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
$userRole  = ucfirst($_SESSION['user_role']);

// --- Database Connection ---
$host = "localhost";
$user = "root";
$pass = "";
$db   = "artisancraft";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

// --- Filters & Sorting ---
$category = isset($_GET['category']) ? intval($_GET['category']) : 0;
$sort     = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$allowedSorts = ['newest', 'price_asc', 'price_desc'];
if (!in_array($sort, $allowedSorts)) $sort = 'newest';

// --- Get Categories with Approved & In-Stock Products ---
$categories = $conn->query("
    SELECT c.id AS craft_id, c.name, COUNT(p.product_id) AS approved_count
    FROM crafts c
    JOIN products p ON p.craft_id = c.id
    WHERE p.status='approved' AND p.stock_quantity > 0
    GROUP BY c.id, c.name
");

// --- Build Product Query ---
$sql = "SELECT p.*, c.name AS craft_name 
        FROM products p
        JOIN crafts c ON p.craft_id = c.id";

$whereClauses = ["p.status='approved'", "p.stock_quantity > 0"]; // only approved and in-stock
if ($category > 0) {
    $whereClauses[] = "p.craft_id = $category";
}

if (!empty($whereClauses)) {
    $sql .= " WHERE " . implode(" AND ", $whereClauses);
}

// Sorting
if ($sort === "price_asc") $sql .= " ORDER BY p.price ASC";
elseif ($sort === "price_desc") $sql .= " ORDER BY p.price DESC";
else $sql .= " ORDER BY p.created_at DESC"; // newest first

$products = $conn->query($sql);
?>

<div class="grid grid-cols-1 md:grid-cols-4 gap-8">

  <!-- Sidebar Filters -->
  <aside class="space-y-6 md:col-span-1">
    <div class="bg-white border border-rose-200 rounded-xl p-5 shadow-sm sticky top-0">

      <!-- Categories -->
      <h3 class="text-lg font-bold text-rose-700 mb-3">Categories</h3>
      <div class="flex flex-wrap md:flex-col gap-2">
        <button class="px-4 py-2 rounded-full border transition filter-btn <?= $category==0 ? 'border-rose-700 text-rose-700 bg-rose-100 shadow-sm font-semibold' : 'border-rose-300 text-gray-700 hover:bg-rose-50' ?>" data-category="0" data-sort="<?= $sort ?>">All</button>
        <?php while ($cat = $categories->fetch_assoc()): ?>
          <button class="px-4 py-2 rounded-full border transition filter-btn <?= $category==$cat['craft_id'] ? 'border-rose-700 text-rose-700 bg-rose-100 shadow-sm font-semibold' : 'border-rose-300 text-gray-700 hover:bg-rose-50' ?>" 
                  data-category="<?= $cat['craft_id'] ?>" data-sort="<?= $sort ?>">
            <?= htmlspecialchars($cat['name']) ?> (<?= $cat['approved_count'] ?>)
          </button>
        <?php endwhile; ?>
      </div>

      <!-- Sorting -->
      <h3 class="text-lg font-bold text-rose-700 mt-6 mb-3">Sort By</h3>
      <div class="flex flex-wrap md:flex-col gap-2">
        <button class="px-4 py-2 rounded-full border transition sort-btn <?= $sort==='newest' ? 'border-rose-700 text-rose-700 bg-rose-100 shadow-sm font-semibold' : 'border-rose-300 text-gray-700 hover:bg-rose-50' ?>" data-category="<?= $category ?>" data-sort="newest">Newest</button>
        <button class="px-4 py-2 rounded-full border transition sort-btn <?= $sort==='price_asc' ? 'border-rose-700 text-rose-700 bg-rose-100 shadow-sm font-semibold' : 'border-rose-300 text-gray-700 hover:bg-rose-50' ?>" data-category="<?= $category ?>" data-sort="price_asc">Price: Low to High</button>
        <button class="px-4 py-2 rounded-full border transition sort-btn <?= $sort==='price_desc' ? 'border-rose-700 text-rose-700 bg-rose-100 shadow-sm font-semibold' : 'border-rose-300 text-gray-700 hover:bg-rose-50' ?>" data-category="<?= $category ?>" data-sort="price_desc">Price: High to Low</button>
      </div>

    </div>
  </aside>

  <!-- Products Grid -->
  <section class="md:col-span-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8" id="mainContent">
    <?php if ($products->num_rows > 0): ?>
      <?php while ($prod = $products->fetch_assoc()): ?>
        <div class="relative bg-white border border-rose-200 shadow-md rounded-2xl overflow-hidden hover:shadow-xl hover:-translate-y-1 transition transform group flex flex-col">
          
          <!-- Product Image -->
          <div class="relative w-full aspect-[4/3] overflow-hidden rounded-t-2xl group">
            <?php if (!empty($prod['main_image'])): ?>
              <img src="<?= htmlspecialchars($prod['main_image']) ?>" alt="<?= htmlspecialchars($prod['name']) ?>" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
            <?php else: ?>
              <div class="w-full h-full bg-rose-100 flex items-center justify-center">
                <span class="text-rose-400 italic">No Image</span>
              </div>
            <?php endif; ?>
            <div class="absolute inset-0 bg-gradient-to-t from-white via-white/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-2">
              <p class="text-gray-800 text-sm shadow-sm"><?= htmlspecialchars($prod['description']) ?></p>
            </div>
          </div>

          <!-- Product Info -->
          <div class="p-4 flex flex-col flex-grow">
            <h2 class="text-lg font-bold text-rose-800 mb-1 line-clamp-1"><?= htmlspecialchars($prod['name']) ?></h2>
            <p class="text-gray-500 text-sm mb-2"><?= htmlspecialchars($prod['craft_name']) ?></p>
            <p class="text-xl font-semibold text-rose-700 mb-2">₹<?= number_format($prod['price'], 2) ?></p>
            
            <!-- Stock Quantity -->
            <p class="mb-3 text-green-600 font-semibold stock">Stock left: <?= $prod['stock_quantity'] ?></p>

            <!-- Action Buttons -->
            <div class="flex gap-3 mt-auto">
              <!-- Add to Cart -->
              <button 
                class="add-to-cart flex items-center justify-center flex-1 px-4 py-2 
                       bg-gradient-to-r from-rose-500 to-rose-600 text-white text-sm font-semibold 
                       shadow hover:shadow-lg transform hover:-translate-y-1 transition 
                       rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400"
                data-id="<?= $prod['product_id'] ?>"
              >
                <i class="fas fa-shopping-cart mr-2"></i> Add
              </button>

              <!-- Favorite -->
              <button 
                class="wishlist flex items-center justify-center px-4 py-2 
                       border-2 border-pink-400 text-pink-400 text-sm font-semibold 
                       rounded-xl hover:bg-gradient-to-r hover:from-pink-400 hover:to-pink-500 hover:text-white 
                       shadow hover:shadow-md transform hover:-translate-y-1 transition focus:outline-none focus:ring-2 focus:ring-amber-400"
                data-id="<?= $prod['product_id'] ?>"
              >
                <i class="fas fa-heart mr-2"></i> Favorite
              </button>
            </div>
          </div>

        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-gray-600 col-span-full text-center">No products found.</p>
    <?php endif; ?>
  </section>
</div>

<!-- Toast Notification -->
<div id="toast" class="fixed bottom-5 right-5 bg-rose-600 text-white px-4 py-2 rounded-xl shadow-lg opacity-0 transition-opacity duration-300 pointer-events-none z-50"></div>
