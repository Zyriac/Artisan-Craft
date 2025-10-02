<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    echo "<p class='text-center text-red-500 mt-10'>Please log in to proceed with payment.</p>";
    exit();
}

$customer_id = $_SESSION['user_id'];
$razorpay_key_id = "rzp_test_RIZ6VfQgTUV4t6";
$razorpay_key_secret = "GYCQW1U2WARvDxoTLQpdisZm";

// Fetch Cart
$cartSql = "SELECT c.product_id, c.quantity, p.name, p.price, p.main_image 
            FROM cart c 
            JOIN products p ON c.product_id = p.product_id 
            WHERE c.customer_id = ?";
$stmt = $conn->prepare($cartSql);
$stmt->bind_param('s', $customer_id);
$stmt->execute();
$cartItems = $stmt->get_result();

$total_amount = 0;
$cart_products = [];
while ($item = $cartItems->fetch_assoc()) {
    $subtotal = $item['price'] * $item['quantity'];
    $total_amount += $subtotal;
    $cart_products[] = $item;
}

// Fetch Customer
$customerSql = "SELECT name, email, phone FROM customers WHERE id = ?";
$stmt = $conn->prepare($customerSql);
$stmt->bind_param('s', $customer_id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();

// Fetch Addresses
$addressSql = "SELECT * FROM address WHERE customer_id = ?";
$stmt = $conn->prepare($addressSql);
$stmt->bind_param('s', $customer_id);
$stmt->execute();
$addresses = $stmt->get_result();

// Function to generate unique 8-char order ID
function generateOrderId($conn) {
    do {
        // Generate a 5-digit random number
        $order_id = 'ORD' . str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
        
        $check = $conn->prepare("SELECT order_id FROM orders WHERE order_id=?");
        $check->bind_param('s', $order_id);
        $check->execute();
        $exists = $check->get_result()->num_rows;
    } while ($exists > 0);
    
    return $order_id;
}


// Handle POST after payment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['razorpay_payment_id'])) {
    $razorpay_payment_id = $_POST['razorpay_payment_id'];
    $address_id = (string) ($_POST['address_id'] ?? '');
    if (empty($address_id)) die("Address not selected");

    $stmt = $conn->prepare("SELECT * FROM address WHERE address_id=? AND customer_id=?");
    $stmt->bind_param('ss', $address_id, $customer_id);
    $stmt->execute();
    $selected_address = $stmt->get_result()->fetch_assoc();
    if (!$selected_address) die("Address not found");

    // Assign variables for bind_param
    $addr_line1 = $selected_address['address_line1'];
    $city = $selected_address['city'];
    $state = $selected_address['state'];
    $country = $selected_address['country'] ?? 'India';
    $postal_code = $selected_address['postal_code'];
    $phone = $selected_address['phone'];

    $conn->begin_transaction();
    try {
        $order_id = generateOrderId($conn);

        // Insert order
        $orderSql = "INSERT INTO orders 
            (order_id, customer_id, address_id, total_amount, status, payment_status,
             address_line1, city, state, country, postal_code, phone)
            VALUES (?, ?, ?, ?, 'processing', 'paid', ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($orderSql);
     $stmt->bind_param(
    'sssdssssss',  // 10 characters → 10 variables
    $order_id,
    $customer_id,
    $address_id,
    $total_amount,
    $addr_line1,
    $city,
    $state,
    $country,
    $postal_code,
    $phone
);

        $stmt->execute();

        // Insert order items
        $itemSql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($itemSql);
        foreach ($cart_products as $item) {
            $stmt->bind_param('ssid', $order_id, $item['product_id'], $item['quantity'], $item['price']);
            $stmt->execute();
        }

        // Update product stock
        $updateStockSql = "UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?";
        $updateStmt = $conn->prepare($updateStockSql);
        foreach ($cart_products as $item) {
            $updateStmt->bind_param('is', $item['quantity'], $item['product_id']);
            $updateStmt->execute();
        }

        // Clear cart
        $stmt = $conn->prepare("DELETE FROM cart WHERE customer_id=?");
        $stmt->bind_param('s', $customer_id);
        $stmt->execute();

        $conn->commit();

        header("Location: payment-success.php?order_id=$order_id");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        die("Payment processing failed: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment - ArtisanCraft</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://kit.fontawesome.com/a2a4d9d1b5.js" crossorigin="anonymous"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-5xl mx-auto p-8 bg-gray-50 rounded-3xl shadow-2xl mt-8">
    <h1 class="text-4xl font-extrabold mb-8 text-gray-800 flex items-center gap-3">
        <i class="fas fa-credit-card text-amber-500"></i> Complete Your Payment
    </h1>

<?php if (empty($cart_products)): ?>
    <div class="text-center py-12">
        <p class="text-lg mb-6 text-gray-600">Your cart is empty. Add items first.</p>
        <button onclick="window.location='products.php'" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl shadow-md">Shop Now</button>
    </div>
<?php elseif ($addresses->num_rows === 0): ?>
    <div class="text-center py-12">
        <p class="text-lg mb-6 text-gray-600">No saved addresses found. Please add an address first.</p>
<button 
    onclick="window.location='CustomerDash.php?page=customer-update.php'" 
    class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl shadow-md transition">
    Add Address
</button>
    </div>
<?php else: ?>
    <!-- Order Summary -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-200">
        <h3 class="text-2xl font-semibold text-gray-700 mb-6">Order Summary</h3>
        <div class="space-y-4">
            <?php foreach ($cart_products as $item): ?>
                <div class="flex justify-between items-center border-b border-gray-200 pb-4">
                    <div class="flex items-center gap-4">
                        <?php if ($item['main_image']): ?>
                            <img src="<?= htmlspecialchars($item['main_image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-20 h-20 object-cover rounded-lg shadow-sm">
                        <?php endif; ?>
                        <div>
                            <span class="font-medium text-gray-800"><?= htmlspecialchars($item['name']) ?></span>
                            <p class="text-sm text-gray-500">Qty: <?= $item['quantity'] ?></p>
                        </div>
                    </div>
                    <span class="font-semibold text-gray-900">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                </div>
            <?php endforeach; ?>
            <div class="flex justify-between items-center pt-6 text-xl font-bold">
                <span>Total Amount:</span>
                <span class="text-amber-600 text-2xl">₹<?= number_format($total_amount, 2) ?></span>
            </div>
        </div>
    </div>

    <!-- Address Selection -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-200">
        <h3 class="text-2xl font-semibold text-gray-700 mb-6">Select Shipping Address</h3>
        <form id="paymentForm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php while ($addr = $addresses->fetch_assoc()): ?>
                    <label class="cursor-pointer p-5 border border-gray-200 rounded-2xl shadow-sm hover:shadow-xl transition bg-gray-50">
                        <input type="radio" name="address_id" value="<?= $addr['address_id'] ?>" class="mr-3 mt-1" required>
                        <div class="space-y-1">
                            <span class="font-semibold text-gray-800"><?= htmlspecialchars($addr['label'] ?? 'Address') ?>:</span>
                            <p class="text-gray-600 text-sm">
                                <?= htmlspecialchars($addr['address_line1']) ?><br>
                                <?= htmlspecialchars($addr['city']) ?>, <?= htmlspecialchars($addr['state']) ?>, <?= htmlspecialchars($addr['country'] ?? 'India') ?> - <?= htmlspecialchars($addr['postal_code']) ?><br>
                                <?php if(!empty($addr['phone'])): ?>Phone: <?= htmlspecialchars($addr['phone']) ?><?php endif; ?>
                            </p>
                        </div>
                    </label>
                <?php endwhile; ?>
            </div>

            <div class="flex flex-col md:flex-row justify-between gap-4 mt-8">
                <button type="button" onclick="window.location='cart.php'" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-2xl">Back to Cart</button>
                <button type="button" id="payNowBtn" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white px-6 py-3 rounded-2xl">Pay ₹<?= number_format($total_amount, 2) ?></button>
            </div>
        </form>
    </div>
<?php endif; ?>
</div>

<script>
function startPayment() {
    const addressRadio = document.querySelector('input[name="address_id"]:checked');
    if (!addressRadio) { alert('Please select a shipping address'); return; }

    const options = {
        "key": "<?= $razorpay_key_id ?>",
        "amount": <?= $total_amount * 100 ?>, // in paise
        "currency": "INR",
        "name": "ArtisanCraft",
        "description": "Order Payment",
        "handler": function (response) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'payment.php';

            const fields = {
                'razorpay_payment_id': response.razorpay_payment_id,
                'address_id': addressRadio.value
            };

            for (const [key, value] of Object.entries(fields)) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = value;
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
        },
        "prefill": {
            "name": "<?= htmlspecialchars($customer['name']) ?>",
            "email": "<?= htmlspecialchars($customer['email']) ?>",
            "contact": "<?= htmlspecialchars($customer['phone']) ?>"
        },
        "theme": { "color": "#F59E0B" }
    };

    const rzp = new Razorpay(options);
    rzp.open();
}

document.getElementById('payNowBtn').onclick = startPayment;
</script>
</body>
</html>
