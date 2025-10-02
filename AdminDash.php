<?php
session_start();

// Protect page: only logged-in admins
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_role'] !== 'admin') {
    header("Location: Login2.html");
    exit;
}

// Store user info for easy use
$userName  = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
$userRole  = ucfirst($_SESSION['user_role']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ArtisanCraft Admin Dashboard</title>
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
            <a href="#" data-url="admindashboard-home.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-amber-700 rounded-r-lg">
              <i class="fas fa-tachometer-alt mr-3"></i><span class="nav-text">Dashboard</span>
            </a>
          </li>
          <li class="mb-2">
            <a href="#" data-url="create-admin.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-amber-700 rounded-r-lg">
              <i class="fas fa-user-shield mr-3"></i><span class="nav-text">Add Admin</span>
            </a>
          </li>
          <li class="mb-2">
            <a href="#" data-url="pending-artisans.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-amber-700 rounded-r-lg">
              <i class="fas fa-users-cog mr-3"></i><span class="nav-text">Pending Artisans</span>
            </a>
          </li>
          <li class="mb-2">
            <a href="#" data-url="approve_products.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-amber-700 rounded-r-lg">
              <i class="fas fa-check-circle mr-3"></i><span class="nav-text">Approve Products</span>
            </a>
          </li>
          <li class="mb-2">
            <a href="#" data-url="product-listings.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-amber-700 rounded-r-lg">
              <i class="fas fa-box-open mr-3"></i><span class="nav-text">Product Listings</span>
            </a>
          </li>
          <li class="mb-2">
            <a href="#" data-url="admin-order.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-amber-700 rounded-r-lg">
              <i class="fas fa-shopping-cart mr-3"></i><span class="nav-text">Orders</span>
            </a>
          </li>
          <li class="mb-2">
            <a href="#" data-url="admin-reports.php" class="nav-item flex items-center px-4 py-3 text-white hover:bg-amber-700 rounded-r-lg">
              <i class="fas fa-chart-bar mr-3"></i><span class="nav-text">Reports</span>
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
          <h1 class="text-2xl font-semibold text-gray-800">Admin Dashboard</h1>
          <div class="flex items-center">
            <i class="fas fa-user-shield text-amber-700 text-2xl mr-3"></i>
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
  // -----------------------------
  // Sidebar toggle
  // -----------------------------
  document.getElementById('sidebarToggle').addEventListener('click', function () {
    const sidebar = document.querySelector('.sidebar');
    const content = document.querySelector('.content');
    const icon = this.querySelector('i');
    sidebar.classList.toggle('sidebar-minimized');
    content.classList.toggle('content-expanded');
    icon.classList.toggle('fa-chevron-left');
    icon.classList.toggle('fa-chevron-right');
  });

  // -----------------------------
  // Load content via AJAX
  // -----------------------------
 function loadContent(url, clickedEl) {
  const content = document.getElementById('mainContent');
  content.innerHTML = '<p class="text-gray-500">Loading...</p>';

  return fetch(url, { cache: 'no-store' })
    .then(res => res.ok ? res.text() : Promise.reject('Failed to load'))
    .then(html => {
      content.innerHTML = html;

      // Highlight active nav
      document.querySelectorAll('.nav-item').forEach(a => a.classList.remove('active'));
      if (clickedEl) clickedEl.classList.add('active');

      // Wire page-specific functionality
      wireCreateAdminIfPresent();
      wireProductApprovalButtons();
      wirePendingArtisanButtons(); // <-- added for artisan approve/reject
      wireOrdersPage();

      return true;
    })
    .catch(err => content.innerHTML = `<p class="text-red-500">Error: ${err}</p>`);
}


  // -----------------------------
  // Sidebar nav delegation
  // -----------------------------
  document.addEventListener('click', function(e){
    const link = e.target.closest('.nav-item[data-url]');
    if(!link) return;
    e.preventDefault();
    loadContent(link.getAttribute('data-url'), link);
  });

  // -----------------------------
  // Initial load
  // -----------------------------
  document.addEventListener('DOMContentLoaded', () => {
    const defaultLink = document.querySelector('.nav-item[data-url="admindashboard-home.php"]');
    if (defaultLink) {
      defaultLink.classList.add('active');
      loadContent('admindashboard-home.php', defaultLink);
    }
  });

  // -----------------------------
  // Create Admin form
  // -----------------------------
  function wireCreateAdminIfPresent() {
    const form = document.getElementById("createAdminForm");
    if (!form) return;
    const messageBox = document.getElementById("adminMessage");

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      const formData = new FormData(form);
      fetch("create-admin-handler.php", {
        method: "POST",
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        messageBox.innerHTML = data.status === "success"
          ? `<p class="text-green-600 font-semibold">✅ ${data.message}</p>`
          : `<p class="text-red-600 font-semibold">❌ ${data.message}</p>`;
        if (data.status === "success") form.reset();
      })
      .catch(err => {
        messageBox.innerHTML = `<p class="text-red-600 font-semibold">❌ Request failed: ${err}</p>`;
      });
    });
  }

  // -----------------------------
  // Toast notification
  // -----------------------------
  function showToast(message, type = "success") {
    const container = document.getElementById("toast-container");
    if (!container) return;
    const toast = document.createElement("div");
    toast.className = `px-4 py-2 rounded shadow text-white transition-opacity duration-500 
      ${type === "success" ? "bg-green-600" : "bg-red-600"}`;
    toast.textContent = message;

    container.appendChild(toast);

    setTimeout(() => {
      toast.style.opacity = "0";
      setTimeout(() => toast.remove(), 500);
    }, 3000);
  }

  // -----------------------------
  // Product CRUD & Modal
  // -----------------------------
  function editProduct(productId) {
    fetch('edit-product-ajax.php?id=' + encodeURIComponent(productId), { cache: 'no-store' })
      .then(res => res.text())
      .then(html => {
        const modal = document.getElementById('editProductModal');
        const modalContent = document.getElementById('modalContent');
        modalContent.innerHTML = html;
        modal.classList.remove('hidden');

        const form = document.getElementById('editProductForm');
        if (!form) return;

        let msgBox = document.getElementById('editProductMessage');
        if (!msgBox) {
          msgBox = document.createElement('div');
          msgBox.id = 'editProductMessage';
          msgBox.className = 'mb-3 text-sm';
          form.prepend(msgBox);
        }

        form.addEventListener('submit', function(e){
          e.preventDefault();
          const formData = new FormData(this);
          fetch('update-product.php', { method:'POST', body: formData })
            .then(res => res.text())
            .then(msg => {
              if (msg.toLowerCase().includes('success')) {
                msgBox.innerHTML = `<p class="text-green-600 font-semibold">✅ ${msg}</p>`;
                setTimeout(() => {
                  closeEditModal();
                  reloadProductListings();
                }, 1000);
              } else {
                msgBox.innerHTML = `<p class="text-red-600 font-semibold">❌ ${msg}</p>`;
              }
            })
            .catch(err => {
              msgBox.innerHTML = `<p class="text-red-600 font-semibold">❌ Failed: ${err}</p>`;
            });
        });
      })
      .catch(err => showToast("Failed to load product: " + err, "error"));
  }

  function closeEditModal() {
    const modal = document.getElementById('editProductModal');
    if (modal) modal.classList.add('hidden');
  }
  const closeModalBtn = document.getElementById('closeModal');
  if (closeModalBtn) closeModalBtn.addEventListener('click', closeEditModal);

  function deleteProduct(id) {
    if (!confirm("Are you sure you want to delete this product?")) return;
    fetch('delete-product.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'id=' + encodeURIComponent(id)
    })
    .then(res => res.text())
    .then(msg => showToast(msg, msg.toLowerCase().includes("success") ? "success" : "error"))
    .catch(err => showToast("Request failed: " + err, "error"))
    .finally(reloadProductListings);
  }

  function reloadProductListings() {
    fetch('product-listings.php', { cache:'no-store' })
      .then(res => res.text())
      .then(html => document.getElementById('mainContent').innerHTML = html)
      .then(() => wireProductApprovalButtons());
  }

  // -----------------------------
  // Approve / Reject Product
  // -----------------------------
  function wireProductApprovalButtons() {
    document.querySelectorAll('.approve-btn').forEach(btn => {
      btn.removeEventListener('click', approveClickHandler);
      btn.addEventListener('click', approveClickHandler);
    });

    document.querySelectorAll('.reject-btn').forEach(btn => {
      btn.removeEventListener('click', rejectClickHandler);
      btn.addEventListener('click', rejectClickHandler);
    });
  }

  function approveClickHandler(e) {
    const id = this.getAttribute('data-id');
    updateStatus(id, 'approved');
  }

  function rejectClickHandler(e) {
    const id = this.getAttribute('data-id');
    updateStatus(id, 'rejected');
  }

  function updateStatus(productId, status) {
    if (!confirm(`Are you sure you want to ${status} this product?`)) return;

    fetch("update_product_status.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `id=${encodeURIComponent(productId)}&status=${encodeURIComponent(status)}`
    })
    .then(res => res.json())
    .then(data => {
      showToast(data.message, data.status === "success" ? "success" : "error");
      if (data.status === "success") {
        loadContent('approve_products.php'); // reload panel
      }
    })
    .catch(err => {
      showToast("Network or server error while updating product.", "error");
      console.error(err);
    });
  }
// -----------------------------
// Wire Pending Artisan Buttons
// -----------------------------
// -----------------------------
// Wire Pending Artisan Buttons
// -----------------------------
function wirePendingArtisanButtons() {
  // Approve buttons
  document.querySelectorAll('.artisan-approve-btn').forEach(btn => {
    btn.removeEventListener('click', artisanApproveHandler);
    btn.addEventListener('click', artisanApproveHandler);
  });

  // Reject buttons
  document.querySelectorAll('.artisan-reject-btn').forEach(btn => {
    btn.removeEventListener('click', artisanRejectHandler);
    btn.addEventListener('click', artisanRejectHandler);
  });
}

// Approve click handler
function artisanApproveHandler(e) {
  const id = this.getAttribute('data-id');
  updateArtisanStatus(id, 1); // 1 = approve
}

// Reject click handler
function artisanRejectHandler(e) {
  const id = this.getAttribute('data-id');
  updateArtisanStatus(id, 2); // 2 = reject
}

// AJAX function to update artisan status
function updateArtisanStatus(artisanId, status) {
  const action = status === 1 ? 'approve' : 'reject';
  if (!confirm(`Are you sure you want to ${action} this artisan?`)) return;

  fetch('update_artisan_status.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `id=${encodeURIComponent(artisanId)}&status=${encodeURIComponent(status)}`
  })
  .then(res => res.text())
  .then(msg => {
    showToast(msg.includes('approved') || msg.includes('rejected') ? msg : 'Error updating artisan', 'success');
    // Reload the pending artisans panel
    loadContent('pending-artisans.php');
  })
  .catch(err => {
    showToast('Network or server error while updating artisan.', 'error');
    console.error(err);
  });
}


  // -----------------------------
  // Orders Page Modal
  // -----------------------------
  function wireOrdersPage() {
    const modal = document.getElementById('orderModal');
    const modalBody = document.getElementById('orderModalBody');
    const closeBtn = document.getElementById('closeOrderModal');
    if (!modal || !modalBody || !closeBtn) return;

    document.querySelectorAll('.view-order-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const orderId = this.dataset.id;
        fetch('order-details.php?id=' + encodeURIComponent(orderId))
          .then(res => res.text())
          .then(html => {
            modalBody.innerHTML = html;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
          })
          .catch(err => alert('Failed to load order details.'));
      });
    });

    closeBtn.addEventListener('click', () => {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    });

    modal.addEventListener('click', (e) => {
      if (e.target === modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
      }
    });
  }
</script>


</body>
</html>