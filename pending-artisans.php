<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'artisancraft';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Get pending artisans
$sql = "SELECT a.id, a.name, a.email, c.name AS craft
        FROM artisans a
        JOIN crafts c ON a.craft_id = c.id
        WHERE a.approved = 0";

$result = mysqli_query($conn, $sql);
?>

<div class="p-6 bg-white rounded shadow">
  <h2 class="text-2xl font-semibold mb-4 text-gray-800">Pending Artisans</h2>

  <?php if (mysqli_num_rows($result) > 0): ?>
    <table class="w-full border-collapse">
      <thead>
        <tr class="bg-gray-100 text-left">
          <th class="p-2 border-b">ID</th>
          <th class="p-2 border-b">Name</th>
          <th class="p-2 border-b">Email</th>
          <th class="p-2 border-b">Craft</th>
          <th class="p-2 border-b">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr class="hover:bg-gray-50">
            <td class="p-2 border-b"><?= $row['id'] ?></td>
            <td class="p-2 border-b"><?= $row['name'] ?></td>
            <td class="p-2 border-b"><?= $row['email'] ?></td>
            <td class="p-2 border-b"><?= $row['craft'] ?></td>
            <td class="p-2 border-b">
              <button data-id="<?= $row['id'] ?>" class="artisan-approve-btn bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">Approve</button>
              <button data-id="<?= $row['id'] ?>" class="artisan-reject-btn bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded ml-2">Reject</button>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="text-gray-600">No pending artisans.</p>
  <?php endif; ?>
</div>
