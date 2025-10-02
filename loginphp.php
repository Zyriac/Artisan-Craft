<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'artisancraft';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Collect form input
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$usertype = $_POST['usertype'] ?? '';
$redirect = $_POST['redirect'] ?? ''; // 🔑 Capture redirect from hidden field

// Basic validation
if (empty($email) || empty($password) || !in_array($usertype, ['customer', 'artisan', 'admin'])) {
    die("Invalid login details.");
}

// Map table
$tableMap = [
    'customer' => 'customers',
    'artisan'  => 'artisans',
    'admin'    => 'admins'
];

$table = $tableMap[$usertype];
$passwordColumn = 'password_hash';

// Build SQL
if ($usertype === 'artisan') {
    $sql = "SELECT id, name, email, $passwordColumn, approved FROM $table WHERE email = ?";
} else {
    $sql = "SELECT id, name, email, $passwordColumn FROM $table WHERE email = ?";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row[$passwordColumn])) {

        // Artisan approval check
        if ($usertype === 'artisan' && $row['approved'] != 1) {
            echo "<script>
                alert('Your artisan registration is pending admin approval.');
                window.location.href = 'Login2.html';
            </script>";
            exit;
        }

        // --- GENERAL SESSION VARIABLES ---
        $_SESSION['user_id']    = $row['id'];
        $_SESSION['user_name']  = $row['name'];
        $_SESSION['user_email'] = $row['email'];
        $_SESSION['user_role']  = $usertype;
        $_SESSION['logged_in']  = true;

        // --- REDIRECT HANDLING ---
        if (!empty($redirect)) {
            // sanitize redirect to avoid external redirects
            $safeRedirect = basename($redirect);
            header("Location: " . $safeRedirect);
            exit;
        }

        // If no redirect, send to default dashboard
        switch($usertype) {
            case 'admin':    $dashboard = 'AdminDash.php'; break;
            case 'customer': $dashboard = 'CustomerDash.php'; break;
            case 'artisan':  $dashboard = 'ArtisanDash.php'; break;
        }
        header("Location: $dashboard");
        exit;

    } else {
        echo "<script>
            alert('Incorrect password. Please try again.');
            window.location.href = 'Login2.html';
        </script>";
    }

} else {
    echo "<script>
        alert('No account found with this email.');
        window.location.href = 'Login2.html';
    </script>";
}

$stmt->close();
$conn->close();
?>
