<?php
include('includes/db_connection.php');

$property_id = $_GET['property_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tenant_id = 1; // Assume tenant is logged in (no session handling)
    $request_date = date('Y-m-d');

    $sql = "INSERT INTO booking_requests (tenant_id, property_id, request_date) 
            VALUES ('$tenant_id', '$property_id', '$request_date')";

    if ($conn->query($sql) === TRUE) {
        echo "Booking request submitted!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Book Property</h1>
    <form action="booking.php?property_id=<?php echo $property_id; ?>" method="POST">
        <button type="submit">Request Booking</button>
    </form>
</body>
</html>
