<?php
include('includes/db_connection.php');

$property_id = $_GET['id'];
$sql = "SELECT * FROM properties WHERE property_id = '$property_id'";
$result = $conn->query($sql);
$property = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Property Details</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1><?php echo $property['title']; ?></h1>
    <p><?php echo $property['description']; ?></p>
    <p>Price: $<?php echo $property['price']; ?></p>
    <p>Address: <?php echo $property['address']; ?></p>
    <a href="booking.php?property_id=<?php echo $property['property_id']; ?>">Book Now</a>
</body>
</html>
