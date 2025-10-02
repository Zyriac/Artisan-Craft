<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: Login2.html");
    exit();
}

$userId = $_SESSION['user_id'];

// Fetch existing customer info
$stmt = $conn->prepare("SELECT name, email, phone FROM customers WHERE id=?");
$stmt->bind_param("s", $userId); // changed from "i" to "s"
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Fetch existing addresses
$addrStmt = $conn->prepare("SELECT * FROM address WHERE customer_id=? ORDER BY address_id ASC");
$addrStmt->bind_param("s", $userId); // changed from "i" to "s"
$addrStmt->execute();
$addrResult = $addrStmt->get_result();
$addresses = $addrResult->fetch_all(MYSQLI_ASSOC);
?>

<div class="p-4 bg-white rounded shadow">
    <h2 class="text-xl font-bold mb-4">Update Profile</h2>

    <form id="customerUpdateForm">
        <label class="block mb-1 font-medium">Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" class="w-full mb-3 p-2 border rounded" required>

        <label class="block mb-1 font-medium">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="w-full mb-3 p-2 border rounded bg-gray-100" readonly>

        <label class="block mb-1 font-medium">Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" class="w-full mb-3 p-2 border rounded">

        <h3 class="text-lg font-semibold mt-4 mb-2">Addresses</h3>

        <div id="existingAddresses">
            <?php foreach($addresses as $addr): ?>
            <div class="address-block mb-4 p-3 border rounded bg-gray-50">
                <input type="hidden" name="address_id[]" value="<?= $addr['address_id'] ?>">

                <label class="block text-sm font-medium text-gray-700">Label</label>
                <input type="text" name="label[]" value="<?= htmlspecialchars($addr['label']) ?>" class="w-full mb-2 p-2 border rounded" required>

                <label class="block text-sm font-medium text-gray-700">Address Line 1</label>
                <input type="text" name="address_line1[]" value="<?= htmlspecialchars($addr['address_line1']) ?>" class="w-full mb-2 p-2 border rounded" required>

                <label class="block text-sm font-medium text-gray-700">City</label>
                <input type="text" name="city[]" value="<?= htmlspecialchars($addr['city']) ?>" class="w-full mb-2 p-2 border rounded" required>

                <label class="block text-sm font-medium text-gray-700">State</label>
                <input type="text" name="state[]" value="<?= htmlspecialchars($addr['state']) ?>" class="w-full mb-2 p-2 border rounded" required>

                <label class="block text-sm font-medium text-gray-700">Postal Code</label>
                <input type="text" name="postal_code[]" value="<?= htmlspecialchars($addr['postal_code']) ?>" class="w-full mb-2 p-2 border rounded" required>

                <label class="block text-sm font-medium text-gray-700">Phone</label>
                <input type="text" name="address_phone[]" value="<?= htmlspecialchars($addr['phone']) ?>" class="w-full mb-2 p-2 border rounded">

                <button type="button" class="text-red-500 mt-1 remove-address-btn" data-id="<?= $addr['address_id'] ?>">❌ Remove</button>
            </div>
            <?php endforeach; ?>
        </div>

        <div id="newAddressContainer" class="hidden"></div>

        <button type="button" id="addNewAddressBtn" class="mb-3 px-4 py-2 bg-blue-600 text-white rounded">Add New Address</button>
        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Save Changes</button>
    </form>
</div>
