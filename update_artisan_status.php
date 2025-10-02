<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'artisancraft';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $status = $_POST['status'] ?? '';

    if ($id && ($status == 1 || $status == 2)) {
        $stmt = $conn->prepare("UPDATE artisans SET approved = ? WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("is", $status, $id);
            if ($stmt->execute()) {
                echo ($status == 1) ? "Artisan approved." : "Artisan rejected.";
            } else {
                echo "Error executing update: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error preparing statement: " . $conn->error;
        }
    } else {
        echo "Invalid input.";
    }
} else {
    echo "Invalid request.";
}

$conn->close();
?>
