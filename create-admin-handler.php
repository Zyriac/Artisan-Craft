<?php
header("Content-Type: application/json");

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'artisancraft';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB connection failed: " . $conn->connect_error]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Invalid email address"]);
    exit;
}

// Check duplicate email or name
$check = $conn->prepare("SELECT id FROM admins WHERE email = ? OR name = ?");
$check->bind_param("ss", $email, $name);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Name or Email already exists"]);
    $check->close();
    exit;
}
$check->close();

// Generate unique Admin ID
do {
    $id = "ADM" . str_pad((string)rand(0, 9999), 4, '0', STR_PAD_LEFT);
    $checkId = $conn->prepare("SELECT id FROM admins WHERE id = ?");
    $checkId->bind_param("s", $id);
    $checkId->execute();
    $checkId->store_result();
} while ($checkId->num_rows > 0);
$checkId->close();

$password_hash = password_hash($password, PASSWORD_BCRYPT);

// Insert new admin
$stmt = $conn->prepare("INSERT INTO admins (id, name, email, password_hash) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Prepare failed: " . $conn->error]);
    exit;
}
$stmt->bind_param("ssss", $id, $name, $email, $password_hash);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Admin created with ID: $id"]);
} else {
    if ($stmt->errno == 1062) {
        echo json_encode(["status" => "error", "message" => "Name or Email already exists"]);
    } else {
        echo json_encode(["status" => "error", "message" => "DB Error: " . $stmt->error]);
    }
}

$stmt->close();
$conn->close();
