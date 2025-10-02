<?php
$host = "localhost";
$user = "root";
$pass = "";  // Default XAMPP MySQL password is empty
$dbname = "artisancraft"; // Use your actual database name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$email = $_POST['email'] ?? '';
$userType = $_POST['user_type'] ?? '';

if (!in_array($userType, ['customers', 'artisans'])) {
    echo "invalid";
    exit;
}

$stmt = $conn->prepare("SELECT id FROM $userType WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "exists";
} else {
    echo "available";
}
?>
