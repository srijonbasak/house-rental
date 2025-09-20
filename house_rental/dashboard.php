<?php
include('includes/db_connection.php');

// Check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user info
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE user_id = '$user_id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

// Redirect based on role
if ($user['role'] == 'ADMIN') {
    header('Location: admin_dashboard.php');
} elseif ($user['role'] == 'OWNER') {
    header('Location: owner_dashboard.php');
} else {
    header('Location: tenant_dashboard.php');
}
?>
