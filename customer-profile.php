<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    echo "<p class='text-center text-red-500 mt-10'>Please log in to view your profile.</p>";
    exit();
}

$customerId = $_SESSION['user_id'];

// Fetch customer info
$customerRes = $conn->query("SELECT * FROM customers WHERE id='$customerId'");
$customer = $customerRes->fetch_assoc();

// Fetch addresses
$addressRes = $conn->query("SELECT * FROM address WHERE customer_id='$customerId'");
$addresses = $addressRes->fetch_all(MYSQLI_ASSOC);
?>

<div class="max-w-4xl mx-auto p-6" id="customer-profile-page">
    <!-- Profile Header -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
        <h1 class="text-2xl font-bold text-rose-800 mb-4">My Profile</h1>
        
        <div class="space-y-2">
            <p><span class="font-semibold text-gray-700">Name:</span> <?= htmlspecialchars($customer['name']) ?></p>
            <p><span class="font-semibold text-gray-700">Email:</span> <?= htmlspecialchars($customer['email']) ?></p>
            <p><span class="font-semibold text-gray-700">Phone:</span> <?= htmlspecialchars($customer['phone']) ?></p>
        </div>

        <button onclick="loadContent('customer-update.php')" 
            class="mt-4 px-4 py-2 bg-rose-600 text-white rounded-lg shadow hover:bg-rose-700 transition">
            <i class="fas fa-edit mr-2"></i> Edit Profile
        </button>
    </div>

    <!-- Address Section -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-xl font-semibold text-rose-800 mb-4">Saved Addresses</h2>

        <?php if (count($addresses) > 0): ?>
            <div class="grid gap-4 sm:grid-cols-2">
                <?php foreach ($addresses as $addr): ?>
                    <div class="border border-rose-200 rounded-xl p-4 shadow-sm hover:shadow-md transition">
                        <h3 class="font-bold text-rose-700"><?= htmlspecialchars($addr['label'] ?? 'Address') ?></h3>
                        <p class="text-gray-700"><?= htmlspecialchars($addr['address_line1']) ?></p>
                        <?php if (!empty($addr['address_line2'])): ?>
                            <p class="text-gray-700"><?= htmlspecialchars($addr['address_line2']) ?></p>
                        <?php endif; ?>
                        <p class="text-gray-700"><?= htmlspecialchars($addr['city']) ?>, <?= htmlspecialchars($addr['state']) ?> - <?= htmlspecialchars($addr['postal_code']) ?></p>
                        <p class="text-gray-700">📞 <?= htmlspecialchars($addr['phone']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-600 italic">No saved addresses yet.</p>
        <?php endif; ?>
    </div>
</div>
