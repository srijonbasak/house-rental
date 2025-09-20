<?php
include('includes/db_connection.php');
session_start();

// Check if owner is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'OWNER') {
    header('Location: login.php');
    exit();
}

$owner_id = $_SESSION['user_id'];
$sql = "SELECT * FROM properties WHERE owner_id = '$owner_id'";
$result = $conn->query($sql);

// Get booking requests for owner's properties
$booking_sql = "SELECT br.*, u.name as tenant_name, p.title as property_title 
                FROM booking_requests br 
                JOIN users u ON br.tenant_id = u.user_id 
                JOIN properties p ON br.property_id = p.property_id 
                WHERE p.owner_id = '$owner_id'
                ORDER BY br.request_date DESC";
$booking_result = $conn->query($booking_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Owner Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Owner Dashboard</h1>
        <nav>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <nav class="owner-nav">
            <a href="#properties" class="active">Your Properties</a>
            <a href="#bookings">Booking Requests</a>
        </nav>

        <section id="properties">
            <h2>Your Properties</h2>
            <a href="add_property.php" class="button">Add New Property</a>
            
            <div class="properties">
            <?php while($row = $result->fetch_assoc()) { 
                // Get property photos
                $photo_sql = "SELECT * FROM property_photos WHERE property_id = " . $row['property_id'] . " LIMIT 1";
                $photo_result = $conn->query($photo_sql);
                $photo = $photo_result->fetch_assoc();
                ?>
                <div class="property-card">
                    <?php if ($photo) { ?>
                        <img src="<?php echo $photo['photo_url']; ?>" alt="Property Image">
                    <?php } ?>
                    <h3><?php echo $row['title']; ?></h3>
                    <p><?php echo $row['description']; ?></p>
                    <p><strong>Price:</strong> $<?php echo $row['price']; ?></p>
                    <p><strong>Address:</strong> <?php echo $row['address']; ?></p>
                    <p><strong>Status:</strong> <?php echo $row['status']; ?></p>
                    <a href="edit_property.php?id=<?php echo $row['property_id']; ?>" class="button">Edit Property</a>
                </div>
            <?php } ?>
        </div>
        </section>

        <section id="bookings">
            <h2>Booking Requests for Your Properties</h2>
            <table>
                <tr>
                    <th>Booking ID</th>
                    <th>Property</th>
                    <th>Tenant</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Status</th>
                </tr>
                <?php while($booking = $booking_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $booking['booking_id']; ?></td>
                        <td><?php echo $booking['property_title']; ?></td>
                        <td><?php echo $booking['tenant_name']; ?></td>
                        <td><?php echo $booking['check_in_date']; ?></td>
                        <td><?php echo $booking['check_out_date']; ?></td>
                        <td><?php echo $booking['status']; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </section>
    </main>
</body>
</html>
