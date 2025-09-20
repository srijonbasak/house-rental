<?php
include('includes/db_connection.php');
session_start();

// Check if tenant is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'TENANT') {
    header('Location: login.php');
    exit();
}

$tenant_id = $_SESSION['user_id'];
// Get bookings with property and payment info
$sql = "SELECT br.*, p.title as property_title, p.price as per_day_price,
        pm.payment_id, pm.amount, pm.payment_method, pm.payment_status, pm.payment_date
        FROM booking_requests br 
        JOIN properties p ON br.property_id = p.property_id 
        LEFT JOIN payments pm ON br.booking_id = pm.booking_id 
        WHERE br.tenant_id = '$tenant_id'
        ORDER BY br.request_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tenant Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Tenant Dashboard</h1>
        <nav>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <nav class="tenant-nav">
            <a href="#bookings" class="active">Your Bookings</a>
            <a href="#payments">Payment History</a>
        </nav>

        <section id="bookings">
            <h2>Your Booking Requests</h2>
            <table>
                <tr>
                    <th>Booking ID</th>
                    <th>Property</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Status</th>
                    <th>Total Amount</th>
                    <th>Payment Status</th>
                    <th>Actions</th>
                </tr>
            <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['booking_id']; ?></td>
                    <td><?php echo $row['property_title']; ?></td>
                    <td><?php echo $row['check_in_date']; ?></td>
                    <td><?php echo $row['check_out_date']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td>$<?php echo $row['amount']; ?></td>
                    <td><?php echo $row['payment_status'] ?: 'Not Paid'; ?></td>
                    <td>
                        <?php if ($row['status'] == 'APPROVED' && (!$row['payment_status'] || $row['payment_status'] == 'PENDING')) { ?>
                            <a href="make_payment.php?booking_id=<?php echo $row['booking_id']; ?>" class="button">Make Payment</a>
                        <?php } ?>
                        <a href="view_booking.php?id=<?php echo $row['booking_id']; ?>" class="button">View Details</a>
                    </td>
                </tr>
            <?php } ?>
            </table>
        </section>

        <section id="payments">
            <h2>Payment History</h2>
            <table>
                <tr>
                    <th>Date</th>
                    <th>Booking</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Status</th>
                </tr>
                <?php 
                // Reset the result pointer to beginning
                $result->data_seek(0);
                while($row = $result->fetch_assoc()) { 
                    if ($row['payment_id']) { // Only show if payment exists
                ?>
                    <tr>
                        <td><?php echo date('Y-m-d', strtotime($row['payment_date'])); ?></td>
                        <td><?php echo $row['property_title']; ?> (Booking #<?php echo $row['booking_id']; ?>)</td>
                        <td>$<?php echo $row['amount']; ?></td>
                        <td><?php echo $row['payment_method']; ?></td>
                        <td><?php echo $row['payment_status']; ?></td>
                    </tr>
                <?php } } ?>
            </table>
        </section>
    </main>
</body>
</html>
