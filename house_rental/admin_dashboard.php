<?php
include('includes/db_connection.php');
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header('Location: login.php');
    exit();
}

$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
        <nav>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <nav class="admin-nav">
            <a href="#users" class="active">Manage Users</a>
            <a href="#bookings">Manage Bookings</a>
            <a href="#properties">View Properties</a>
        </nav>

        <section id="users">
            <h2>Manage Users</h2>
            <table>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php while($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['user_id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['role']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <?php if ($row['status'] == 'PENDING') { ?>
                                <a href="approve_user.php?id=<?php echo $row['user_id']; ?>&action=approve" class="button">Approve</a>
                                <a href="approve_user.php?id=<?php echo $row['user_id']; ?>&action=reject" class="button">Reject</a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </section>

        <section id="bookings">
            <h2>Manage Booking Requests</h2>
            <?php
            $booking_sql = "SELECT br.*, u.name as tenant_name, p.title as property_title 
                          FROM booking_requests br 
                          JOIN users u ON br.tenant_id = u.user_id 
                          JOIN properties p ON br.property_id = p.property_id 
                          WHERE br.status = 'PENDING'";
            $booking_result = $conn->query($booking_sql);
            ?>
            <table>
                <tr>
                    <th>Booking ID</th>
                    <th>Tenant</th>
                    <th>Property</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Actions</th>
                </tr>
                <?php while($booking = $booking_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $booking['booking_id']; ?></td>
                        <td><?php echo $booking['tenant_name']; ?></td>
                        <td><?php echo $booking['property_title']; ?></td>
                        <td><?php echo $booking['check_in_date']; ?></td>
                        <td><?php echo $booking['check_out_date']; ?></td>
                        <td>
                            <a href="approve_booking.php?id=<?php echo $booking['booking_id']; ?>&action=approve" class="button">Approve</a>
                            <a href="approve_booking.php?id=<?php echo $booking['booking_id']; ?>&action=reject" class="button">Reject</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </section>

        <section id="properties">
            <h2>All Properties</h2>
            <?php
            $property_sql = "SELECT p.*, u.name as owner_name 
                           FROM properties p 
                           JOIN users u ON p.owner_id = u.user_id";
            $property_result = $conn->query($property_sql);
            ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Owner</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php while($property = $property_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $property['property_id']; ?></td>
                        <td><?php echo $property['title']; ?></td>
                        <td><?php echo $property['owner_name']; ?></td>
                        <td>$<?php echo $property['price']; ?></td>
                        <td><?php echo $property['status']; ?></td>
                        <td>
                            <a href="property.php?id=<?php echo $property['property_id']; ?>" class="button">View</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </section>
    </main>
</body>
</html>
