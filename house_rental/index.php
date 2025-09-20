<?php
include('includes/db_connection.php');

// Get filters
$status = isset($_GET['status']) ? $_GET['status'] : 'AVAILABLE';
$min_price = isset($_GET['min_price']) ? $_GET['min_price'] : '';
$max_price = isset($_GET['max_price']) ? $_GET['max_price'] : '';
$property_type = isset($_GET['property_type']) ? $_GET['property_type'] : '';

// Build query
$sql = "SELECT p.*, u.name as owner_name, 
        (SELECT photo_url FROM property_photos WHERE property_id = p.property_id LIMIT 1) as photo 
        FROM properties p 
        JOIN users u ON p.owner_id = u.user_id 
        WHERE 1=1";

if ($status) {
    $sql .= " AND p.status = '$status'";
}
if ($min_price) {
    $sql .= " AND p.price >= '$min_price'";
}
if ($max_price) {
    $sql .= " AND p.price <= '$max_price'";
}
if ($property_type) {
    $sql .= " AND p.property_type = '$property_type'";
}

$result = $conn->query($sql);

// Get unique property types for filter
$types_sql = "SELECT DISTINCT property_type FROM properties";
$types_result = $conn->query($types_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>House Rental</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <img src="assets/images/logo.png" alt="House Rental Logo">
        <nav>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>
    <main>
        <h1>Property Listings</h1>
        
        <div class="filters">
            <form method="GET" action="index.php">
                <div class="filter-group">
                    <label>Status:</label>
                    <select name="status">
                        <option value="AVAILABLE" <?php echo $status == 'AVAILABLE' ? 'selected' : ''; ?>>Available</option>
                        <option value="BOOKED" <?php echo $status == 'BOOKED' ? 'selected' : ''; ?>>Booked</option>
                        <option value="MAINTENANCE" <?php echo $status == 'MAINTENANCE' ? 'selected' : ''; ?>>Maintenance</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Price Range:</label>
                    <input type="number" name="min_price" placeholder="Min Price" value="<?php echo $min_price; ?>">
                    <input type="number" name="max_price" placeholder="Max Price" value="<?php echo $max_price; ?>">
                </div>
                <div class="filter-group">
                    <label>Property Type:</label>
                    <select name="property_type">
                        <option value="">All Types</option>
                        <?php while($type = $types_result->fetch_assoc()) { ?>
                            <option value="<?php echo $type['property_type']; ?>" 
                                <?php echo $property_type == $type['property_type'] ? 'selected' : ''; ?>>
                                <?php echo $type['property_type']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <button type="submit">Apply Filters</button>
            </form>
        </div>

        <div class="properties">
            <?php while($row = $result->fetch_assoc()) { ?>
                <div class="property">
                    <h2><?php echo $row['title']; ?></h2>
                    <p><?php echo $row['address']; ?></p>
                    <p>Price: $<?php echo $row['price']; ?></p>
                    <a href="property.php?id=<?php echo $row['property_id']; ?>">View Details</a>
                </div>
            <?php } ?>
        </div>
    </main>
</body>
</html>
