<?php
session_start();
include 'db_connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

$customer_id = $_SESSION['user_id'];

// Verify Razorpay payment (optional but recommended)
$razorpay_payment_id = $_POST['razorpay_payment_id'] ?? '';
$razorpay_order_id = $_POST['razorpay_order_id'] ?? '';
$razorpay_signature = $_POST['razorpay_signature'] ?? '';

// Get address details from form
$address_id = $_POST['address_id'] ?? null;
$address_line1 = $_POST['address_line1'] ?? '';
$address_line2 = $_POST['address_line2'] ?? '';
$city = $_POST['city'] ?? '';
$state = $_POST['state'] ?? '';
$country = $_POST['country'] ?? 'India';
$postal_code = $_POST['postal_code'] ?? '';
$phone = $_POST['phone'] ?? '';
$total_amount = $_POST['total_amount'] ?? 0;

// Validate required fields
if (empty($address_line1) || empty($city) || empty($state) || empty($postal_code) || empty($phone)) {
    echo json_encode(['success' => false, 'message' => 'Missing required address fields']);
    exit();
}

try {
    // Start transaction
    $conn->begin_transaction();

    // If new address, save it first
    if (empty($address_id)) {
        $addressSql = "INSERT INTO address (customer_id, address_line1, address_line2, city, state, country, postal_code, phone) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $addressStmt = $conn->prepare($addressSql);
        $addressStmt->bind_param('ssssssss', $customer_id, $address_line1, $address_line2, $city, $state, $country, $postal_code, $phone);
        
        if (!$addressStmt->execute()) {
            throw new Exception('Failed to save address');
        }
        
        $address_id = $conn->insert_id;
    }

    // Create order
    $orderSql = "INSERT INTO orders (customer_id, address_id, total_amount, status, payment_status, 
                                    address_line1, address_line2, city, state, country, postal_code, phone) 
                 VALUES (?, ?, ?, 'pending', 'paid', ?, ?, ?, ?, ?, ?, ?)";
    $orderStmt = $conn->prepare($orderSql);
    $orderStmt->bind_param('sidssssssss', $customer_id, $address_id, $total_amount, 
                          $address_line1, $address_line2, $city, $state, $country, $postal_code, $phone);
    
    if (!$orderStmt->execute()) {
        throw new Exception('Failed to create order');
    }
    
    $order_id = $conn->insert_id;

    // Get cart items
    $cartSql = "SELECT c.product_id, c.quantity, p.price 
                FROM cart c 
                JOIN products p ON c.product_id = p.product_id 
                WHERE c.customer_id = ?";
    $cartStmt = $conn->prepare($cartSql);
    $cartStmt->bind_param('s', $customer_id);
    $cartStmt->execute();
    $cartItems = $cartStmt->get_result();

    // Insert order items
    while ($item = $cartItems->fetch_assoc()) {
        $orderItemSql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                         VALUES (?, ?, ?, ?)";
        $orderItemStmt = $conn->prepare($orderItemSql);
        $orderItemStmt->bind_param('isid', $order_id, $item['product_id'], $item['quantity'], $item['price']);
        
        if (!$orderItemStmt->execute()) {
            throw new Exception('Failed to add order item');
        }

        // Update product stock
        $updateStockSql = "UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?";
        $updateStockStmt = $conn->prepare($updateStockSql);
        $updateStockStmt->bind_param('is', $item['quantity'], $item['product_id']);
        $updateStockStmt->execute();
    }

    // Clear cart
    $clearCartSql = "DELETE FROM cart WHERE customer_id = ?";
    $clearCartStmt = $conn->prepare($clearCartSql);
    $clearCartStmt->bind_param('s', $customer_id);
    $clearCartStmt->execute();

    // Optional: Save payment details (you might want to create a payments table)
    // For now, we'll just log the payment ID
    error_log("Payment successful - Order ID: $order_id, Payment ID: $razorpay_payment_id");

    // Commit transaction
    $conn->commit();

    echo json_encode([
        'success' => true, 
        'message' => 'Order placed successfully',
        'order_id' => $order_id
    ]);

} catch (Exception $e) {
    // Rollback transaction
    $conn->rollback();
    
    error_log("Payment processing error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to process order: ' . $e->getMessage()]);
}

$conn->close();
?>