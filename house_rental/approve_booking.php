<?php
include('includes/db_connection.php');
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header('Location: login.php');
    exit();
}

$booking_id = $_GET['id'];
$action = $_GET['action'];
$admin_id = $_SESSION['user_id'];

if ($action == 'approve') {
    $sql = "UPDATE booking_requests SET 
            status = 'APPROVED',
            approved_by = '$admin_id',
            approved_at = NOW()
            WHERE booking_id = '$booking_id'";
    
    // Also update property status to BOOKED
    $property_sql = "UPDATE properties p 
                    JOIN booking_requests br ON p.property_id = br.property_id 
                    SET p.status = 'BOOKED' 
                    WHERE br.booking_id = '$booking_id'";
    $conn->query($property_sql);
} else if ($action == 'reject') {
    $sql = "UPDATE booking_requests SET 
            status = 'REJECTED',
            approved_by = '$admin_id',
            approved_at = NOW()
            WHERE booking_id = '$booking_id'";
}

if ($conn->query($sql) === TRUE) {
    header('Location: admin_dashboard.php#bookings');
} else {
    echo "Error updating booking: " . $conn->error;
}
?>
