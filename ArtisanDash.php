<?php
session_start();

// Protect the page: only logged-in users can access
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_role'] !== 'artisan') {
    header("Location: Login2.html");
    exit;
}

// Store user info for easy use in the page
$userName  = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
$userRole  = ucfirst($_SESSION['user_role']); // Capitalize first letter
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ArtisanCraft Artisan Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    /* Sidebar */
.sidebar {
  transition: all 0.3s;
  background-color: #d97706; /* amber-700 */
  color: white;
}
.sidebar-minimized {
  width: 80px !important;
}
.sidebar-minimized .nav-text,
.sidebar-minimized .logo-text {
  display: none;
}
.sidebar-minimized .nav-item {
  justify-content: center;
}

/* Content */
.content {
  transition: margin-left 0.3s;
}
.content-expanded {
  margin-left: 80px;
}

/* Sidebar toggle button */
#sidebarToggle {
  transition: transform 0.3s ease;
  z-index: 999;
  background-color: #b45309; /* amber-600 */
}
#sidebarToggle:hover {
  background-color: #d97706; /* amber-700 */
}
#sidebarToggle i {
  transition: transform 0.3s ease;
}

/* Navigation items */
.nav-item.active {
  background-color: rgb(120, 53, 15);
}
.nav-item {
  transition: background-color 0.2s;
}

/* Header */
header {
  box-shadow: 0 1px 3px rgba(0,0,0,0.1);
  z-index: 10;
}

/* Main content */
main {
  overflow: auto;
  padding: 1.5rem; /* Tailwind p-6 */
  color: #6b7280; /* gray-500 */
}

/* Text & Typography tweaks */
.text-xs {
  font-size: 0.75rem;
}
.text-amber-700 {
  color: #b45309;
}
.text-gray-500 {
  color: #6b7280;
}
.text-gray-800 {
  color: #1f2937;
}
.text-2xl {
  font-size: 1.5rem;
}
.text-xl {
  font-size: 1.25rem;
}
.font-semibold {
  font-weight: 600;
}
.font-bold {
  font-weight: 700;
}
.italic {
  font-style: italic;
}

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
      <a href="#" data-url="artisandashboard-home.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-amber-700 rounded-r-lg">
        <i class="fas fa-tachometer-alt mr-3"></i><span class="nav-text">Dashboard</span>
      </a>
    </li>
    <li class="mb-2">
  <a href="#" data-url="artisanaddproducts.html" class="nav-item flex items-center px-4 py-3 text-white hover:bg-amber-700 rounded-r-lg">
    <i class="fas fa-plus-circle mr-3"></i>
    <span class="nav-text">Add Product</span>
  </a>
</li>
    <li class="mb-2">
      <a href="#" data-url="artisanproducts.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-amber-700 rounded-r-lg">
        <i class="fas fa-box-open mr-3"></i><span class="nav-text">My Products</span>
      </a>
    </li>
    <!-- Orders Sub-Panels -->
    <li class="mb-2">
      <a href="#" data-url="orders-ongoing.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-amber-700 rounded-r-lg">
        <i class="fas fa-spinner mr-3"></i><span class="nav-text">Ongoing Orders</span>
      </a>
    </li>
    <li class="mb-2">
      <a href="#" data-url="orders-completed.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-amber-700 rounded-r-lg">
        <i class="fas fa-check-circle mr-3"></i><span class="nav-text">Completed Orders</span>
      </a>
    </li>
  </ul>
</nav>

    <!-- Sidebar Toggle -->
    <button id="sidebarToggle" class="absolute right-0 top-1/2 transform -translate-y-1/2 bg-amber-700 hover:bg-amber-600 text-white p-2 rounded-full shadow-lg -mr-3">
      <i class="fas fa-chevron-left text-lg transition-transform duration-300"></i>
    </button>
    <!-- Logout -->
    <div class="p-4 border-t border-amber-700">
      <a href="logout.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-amber-700 rounded-lg" id="logoutBtn">
        <i class="fas fa-sign-out-alt mr-3"></i><span class="nav-text">Logout</span>
      </a>
    </div>
  </div>

  <!-- Main Content -->
  <div class="content flex-1 flex flex-col ml-16">
    <header class="bg-white shadow-sm z-10">
      <div class="flex justify-between items-center px-6 py-4">
        <h1 class="text-2xl font-semibold text-gray-800">Artisan Dashboard</h1>
        <div class="flex items-center">
          <i class="fas fa-user-gear text-amber-700 text-2xl mr-3"></i>
          <div>
            <p class="text-xs text-gray-500"><?php echo htmlspecialchars($userEmail); ?></p>
            <p class="text-xs text-amber-700 font-bold italic"><?php echo strtoupper($userRole); ?></p>
          </div>
        </div>
      </div>
    </header>

    <main class="flex-1 overflow-auto p-6">
      <div id="mainContent" class="text-gray-500">Loading...</div>
    </main>
  </div>
</div>

<script>
 // --- Sidebar toggle ---
document.getElementById('sidebarToggle').addEventListener('click', function () {
  const sidebar = document.querySelector('.sidebar');
  const content = document.querySelector('.content');
  const icon = this.querySelector('i');
  sidebar.classList.toggle('sidebar-minimized');
  content.classList.toggle('content-expanded');
  icon.classList.toggle('fa-chevron-left');
  icon.classList.toggle('fa-chevron-right');
});

// --- Load content via AJAX ---
function loadContent(url, clickedEl) {
  const content = document.getElementById('mainContent');
  content.innerHTML = '<p class="text-gray-500">Loading...</p>';
  fetch(url, { cache: 'no-store' })
    .then(res => res.ok ? res.text() : Promise.reject('Failed to load'))
    .then(html => {
      content.innerHTML = html;

      // Attach Add Products JS dynamically if needed
      if (url === 'artisanaddproducts.html') attachAddProductsJS();
    })
    .catch(err => content.innerHTML = `<p class="text-red-500">Error: ${err}</p>`);

  document.querySelectorAll('.nav-item').forEach(a => a.classList.remove('active'));
  if (clickedEl) clickedEl.classList.add('active');
}

// --- Sidebar nav delegation ---
document.addEventListener('click', function(e){
  const link = e.target.closest('.nav-item[data-url]');
  if(!link) return;
  e.preventDefault();
  loadContent(link.getAttribute('data-url'), link);
});

// --- Initial load ---
window.addEventListener('DOMContentLoaded', () => {
  const defaultLink = document.querySelector('.nav-item[data-url="artisandashboard-home.php"]');
  if (defaultLink) {
    defaultLink.classList.add('active');
    loadContent('artisandashboard-home.php', defaultLink);
  }
});

// --- Attach Add Products JS ---
function attachAddProductsJS() {
  const form = document.querySelector('#mainContent form');
  if (!form) return;

  const fileInput = form.querySelector('#productImage');
  const fileNameSpan = form.querySelector('#file-name');

  // File input change
  fileInput.addEventListener('change', function(e) {
    fileNameSpan.textContent = e.target.files.length > 0 ? e.target.files[0].name : 'Click to Upload Product Image';
  });

  // AJAX form submission
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(form);
    const mainContent = document.getElementById('mainContent');
    mainContent.innerHTML = '<p class="text-gray-500">Submitting...</p>';

    fetch('artisanaddproductsprocess.php', { method: 'POST', body: formData })
      .then(res => res.json())
      .then(data => {
        if (data.status === 'success') {
          mainContent.innerHTML = `<p class="text-green-600 font-semibold mb-4">${data.message}</p>`;
          form.reset();
          fileNameSpan.textContent = 'Click to Upload Product Image';
          // Optional: reload Add Products form after 2s
          setTimeout(() => {
            loadContent('artisanaddproducts.html', document.querySelector('.nav-item[data-url="artisanaddproducts.html"]'));
          }, 2000);
        } else {
          mainContent.innerHTML = `<p class="text-red-600 font-semibold">${data.message}</p>`;
        }
      })
      .catch(err => {
        mainContent.innerHTML = `<p class="text-red-600 font-semibold">AJAX Error: ${err}</p>`;
      });
  });
}
// AJAX call to mark order as complete
function completeOrder(orderId) {
    if (!confirm('Are you sure you want to mark this order as completed?')) return;

    fetch('complete_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ order_id: orderId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            alert(data.message);
            // Reload the ongoing orders content
            loadContent('orders-ongoing.php', document.querySelector('.nav-item[data-url="orders-ongoing.php"]'));
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => alert('AJAX Error: ' + err));
}
</script>
</body>
</html>
