<?php
include('includes/db_connection.php');
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'TENANT') {
    header('Location: login.php');
    exit();
}

$booking_id = $_GET['booking_id'];
$tenant_id = $_SESSION['user_id'];

// Get booking details
$sql = "SELECT br.*, p.title as property_title, p.price as per_day_price 
        FROM booking_requests br 
        JOIN properties p ON br.property_id = p.property_id 
        WHERE br.booking_id = '$booking_id' AND br.tenant_id = '$tenant_id'";
$result = $conn->query($sql);
$booking = $result->fetch_assoc();

// Calculate total amount
$days = (strtotime($booking['check_out_date']) - strtotime($booking['check_in_date'])) / (60 * 60 * 24);
$total_amount = $booking['per_day_price'] * $days;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment_method = $_POST['payment_method'];
    
    $sql = "INSERT INTO payments (booking_id, amount, payment_method, payment_status) 
            VALUES ('$booking_id', '$total_amount', '$payment_method', 'PENDING')";
    
    if ($conn->query($sql) === TRUE) {
        header('Location: tenant_dashboard.php#payments');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Make Payment</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Make Payment</h1>
        <nav>
            <a href="tenant_dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <div class="booking-details">
            <h2>Booking Details</h2>
            <p><strong>Property:</strong> <?php echo $booking['property_title']; ?></p>
            <p><strong>Check-in:</strong> <?php echo $booking['check_in_date']; ?></p>
            <p><strong>Check-out:</strong> <?php echo $booking['check_out_date']; ?></p>
            <p><strong>Total Amount:</strong> $<?php echo $total_amount; ?></p>
        </div>

        <form action="make_payment.php?booking_id=<?php echo $booking_id; ?>" method="POST">
            <div>
                <label>Payment Method:</label>
                <select name="payment_method" required>
                    <option value="CASH">Cash</option>
                    <option value="CARD">Card</option>
                    <option value="TRANSFER">Bank Transfer</option>
                </select>
            </div>
            <p><small>Note: After selecting your payment method, the payment will be marked as pending until confirmed by the admin.</small></p>
            <button type="submit">Submit Payment</button>
        </form>
    </main>
</body>
</html>
