<?php
include 'db_connection.php';

// Get pending products
$sql = "SELECT p.product_id, p.name, p.price, a.name AS artisan_name, c.name AS craft
        FROM products p
        JOIN artisans a ON p.artisan_id = a.id
        JOIN crafts c ON p.craft_id = c.id
        WHERE p.status = 'pending'";
$result = mysqli_query($conn, $sql);
?>

<div class="p-6 bg-white rounded shadow">
  <h2 class="text-2xl font-semibold mb-4 text-gray-800">Pending Products</h2>

  <?php if (mysqli_num_rows($result) > 0): ?>
    <table class="w-full border-collapse">
      <thead>
        <tr class="bg-gray-100 text-left">
          <th class="p-2 border-b">ID</th>
          <th class="p-2 border-b">Name</th>
          <th class="p-2 border-b">Price</th>
          <th class="p-2 border-b">Artisan</th>
          <th class="p-2 border-b">Craft</th>
          <th class="p-2 border-b">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr class="hover:bg-gray-50">
            <td class="p-2 border-b"><?= $row['product_id'] ?></td>
            <td class="p-2 border-b"><?= htmlspecialchars($row['name']) ?></td>
            <td class="p-2 border-b"><?= $row['price'] ?></td>
            <td class="p-2 border-b"><?= htmlspecialchars($row['artisan_name']) ?></td>
            <td class="p-2 border-b"><?= htmlspecialchars($row['craft']) ?></td>
            <td class="p-2 border-b space-x-2">
              <button 
                class="approve-btn bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded" 
                data-id="<?= $row['product_id'] ?>">
                Approve
              </button>
              <button 
                class="reject-btn bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded" 
                data-id="<?= $row['product_id'] ?>">
                Reject
              </button>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="text-gray-600">No pending products.</p>
  <?php endif; ?>
</div>

<div id="toast-container" class="fixed top-4 right-4 space-y-2 z-50"></div>

