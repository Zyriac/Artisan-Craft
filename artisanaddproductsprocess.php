<?php
session_start();
header('Content-Type: application/json'); // tell JS we return JSON

// --- DB Connection ---
$host = "localhost";
$user = "root";
$pass = "";
$db   = "artisancraft";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(['status'=>'error','message'=>"DB connection failed: ".$conn->connect_error]);
    exit;
}

// --- Ensure artisan is logged in ---
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['user_role'] !== 'artisan') {
    echo json_encode(['status'=>'error','message'=>"Unauthorized access."]);
    exit;
}

$artisanId = $_SESSION['user_id'];

// --- Get artisan's craft_id ---
$craft_id = null;
$stmt = $conn->prepare("SELECT craft_id FROM artisans WHERE id = ?");
$stmt->bind_param("s", $artisanId);
$stmt->execute();
$stmt->bind_result($craft_id);
$stmt->fetch();
$stmt->close();

if (!$craft_id) {
    echo json_encode(['status'=>'error','message'=>"Could not fetch artisan's craft category."]);
    exit;
}

// --- Handle form ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $productName = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price       = $_POST['price'] ?? 0;
    $stock       = $_POST['stock_quantity'] ?? 0;

    $productId = "PRD" . rand(1000, 9999);

    // --- File Upload ---
    $imagePath = null;
    if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileTmp  = $_FILES['main_image']['tmp_name'];
        $fileName = uniqid("prod_") . "_" . basename($_FILES['main_image']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($fileTmp, $targetFile)) {
            $imagePath = $targetFile;
        }
    }

    // --- Insert Product ---
    $sql = "INSERT INTO products 
            (product_id, artisan_id, name, description, price, stock_quantity, main_image, status, craft_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssdisi", 
        $productId, $artisanId, $productName, $description, $price, $stock, $imagePath, $craft_id
    );

    if ($stmt->execute()) {
        echo json_encode(['status'=>'success','message'=>"Product added successfully! Waiting for admin approval."]);
    } else {
        echo json_encode(['status'=>'error','message'=>$stmt->error]);
    }
    $stmt->close();
    $conn->close();
}
?>
