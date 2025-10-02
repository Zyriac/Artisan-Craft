<?php
session_start();
include 'db_connection.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','message'=>'Please log in']);
    exit();
}

// Make sure customer_id is string since DB column is VARCHAR(8)
$customerId = (string)$_SESSION['user_id'];

// ----------------- Update customer info -----------------
$name  = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';

$stmt = $conn->prepare("UPDATE customers SET name=?, phone=? WHERE id=?");
$stmt->bind_param("sss", $name, $phone, $customerId);
$stmt->execute();

// ----------------- Update existing addresses -----------------
$addressIds   = $_POST['address_id'] ?? [];
$labels       = $_POST['label'] ?? [];
$lines        = $_POST['address_line1'] ?? [];
$cities       = $_POST['city'] ?? [];
$states       = $_POST['state'] ?? [];
$postalCodes  = $_POST['postal_code'] ?? [];
$phones       = $_POST['address_phone'] ?? [];

for ($i = 0; $i < count($addressIds); $i++) {
    if (empty($labels[$i]) || empty($lines[$i]) || empty($cities[$i]) || empty($states[$i]) || empty($postalCodes[$i])) continue;

    $stmt = $conn->prepare("
        UPDATE address 
        SET label=?, address_line1=?, city=?, state=?, postal_code=?, phone=? 
        WHERE address_id=? AND customer_id=?
    ");
    $stmt->bind_param(
        "ssssssss",
        $labels[$i],
        $lines[$i],
        $cities[$i],
        $states[$i],
        $postalCodes[$i],
        $phones[$i],
        $addressIds[$i],
        $customerId
    );
    $stmt->execute();
}

// ----------------- Insert new addresses -----------------
$newLabels      = $_POST['label_new'] ?? [];
$newLines       = $_POST['address_line1_new'] ?? [];
$newCities      = $_POST['city_new'] ?? [];
$newStates      = $_POST['state_new'] ?? [];
$newPostals     = $_POST['postal_code_new'] ?? [];
$newPhones      = $_POST['address_phone_new'] ?? [];

for ($i = 0; $i < count($newLabels); $i++) {
    if (empty($newLines[$i]) || empty($newCities[$i]) || empty($newStates[$i]) || empty($newPostals[$i])) continue;

    $stmt = $conn->prepare("
        INSERT INTO address (customer_id, label, address_line1, city, state, postal_code, phone) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "sssssss",
        $customerId,
        $newLabels[$i],
        $newLines[$i],
        $newCities[$i],
        $newStates[$i],
        $newPostals[$i],
        $newPhones[$i]
    );
    $stmt->execute();
}

echo json_encode(['status'=>'success','message'=>'Profile updated successfully']);
$conn->close();
