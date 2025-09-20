<?php
// Database configuration
$host = 'localhost';      // Database host
$username = 'root';       // Database username
$password = '';          // Database password - default empty for XAMPP
$database = 'house_rental'; // Database name

// Create connection
try {
    $conn = new mysqli($host, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
} catch (Exception $e) {
    // Log error (in a production environment)
    die("Connection failed. Please try again later.");
}

// Set charset to handle special characters correctly
$conn->set_charset("utf8mb4");
    header('Location: owner_dashboard.php');
} else {
    header('Location: tenant_dashboard.php');
}
?>
