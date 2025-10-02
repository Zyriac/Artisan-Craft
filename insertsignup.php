<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'artisancraft'; // your database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

function generateId($prefix) {
    $number = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
    return $prefix . $number;
}
// Collect data from POST
$name     = $_POST['name'] ?? '';
$email    = $_POST['email'] ?? '';
$phone    = $_POST['phone'] ?? '';
$password = $_POST['password'] ?? '';
$userType = $_POST['usertype'] ?? '';
$craftId  = (int)$_POST['craft'] ?? null;

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

if ($userType === 'customer') {
    $id = generateId('CUS');

    $stmt = $conn->prepare("INSERT INTO customers (id, name, email, phone, password_hash) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $id, $name, $email, $phone, $hashed_password);

} elseif ($userType === 'artisan') {
    if (!$craftId) {
        echo "Craft not selected.";
        exit;
    }

    $id = generateId('ART');

    $stmt = $conn->prepare("INSERT INTO artisans (id, name, email, phone, password_hash, craft_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $id, $name, $email, $phone, $hashed_password, $craftId);

} else {
    echo "Invalid user type.";
    exit;
}

// Try executing the query
if ($stmt->execute()) {
    header("Location: Login2.html"); // or your login page path
    exit;
} else {
    echo "error: " . $stmt->error;
}
?>
