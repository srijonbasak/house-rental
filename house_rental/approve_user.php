<?php
include('includes/db_connection.php');
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header('Location: login.php');
    exit();
}

$user_id = $_GET['id'];
$action = $_GET['action'];

if ($action == 'approve') {
    $sql = "UPDATE users SET status = 'APPROVED' WHERE user_id = '$user_id'";
} else if ($action == 'reject') {
    $sql = "UPDATE users SET status = 'REJECTED' WHERE user_id = '$user_id'";
}

if ($conn->query($sql) === TRUE) {
    header('Location: admin_dashboard.php#users');
} else {
    echo "Error updating user: " . $conn->error;
}
?>
