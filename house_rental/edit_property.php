<?php
include('includes/db_connection.php');
session_start();

// Check if owner is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'OWNER') {
    header('Location: login.php');
    exit();
}

$property_id = $_GET['id'];
$owner_id = $_SESSION['user_id'];

// Get property details
$sql = "SELECT * FROM properties WHERE property_id = '$property_id' AND owner_id = '$owner_id'";
$result = $conn->query($sql);
$property = $result->fetch_assoc();

// Get property photos
$photo_sql = "SELECT * FROM property_photos WHERE property_id = '$property_id'";
$photo_result = $conn->query($photo_sql);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $address = $_POST['address'];
    $status = $_POST['status'];

    // Update property
    $update_sql = "UPDATE properties SET 
                   title = '$title',
                   description = '$description',
                   price = '$price',
                   address = '$address',
                   status = '$status'
                   WHERE property_id = '$property_id' AND owner_id = '$owner_id'";
    
    if ($conn->query($update_sql) === TRUE) {
        // Handle new photo uploads
        if (isset($_FILES['photos'])) {
            $files = $_FILES['photos'];
            
            for ($i = 0; $i < count($files['name']); $i++) {
                if ($files['error'][$i] === 0) {
                    $target_dir = "uploads/";
                    if (!file_exists($target_dir)) {
                        mkdir($target_dir, 0777, true);
                    }
                    
                    $file_name = time() . '_' . $files['name'][$i];
                    $target_file = $target_dir . $file_name;
                    
                    if (move_uploaded_file($files['tmp_name'][$i], $target_file)) {
                        $photo_sql = "INSERT INTO property_photos (property_id, photo_url) VALUES ('$property_id', '$target_file')";
                        $conn->query($photo_sql);
                    }
                }
            }
        }
        header('Location: owner_dashboard.php');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Property</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Edit Property</h1>
        <nav>
            <a href="owner_dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <form action="edit_property.php?id=<?php echo $property_id; ?>" method="POST" enctype="multipart/form-data">
            <div>
                <label>Title:</label>
                <input type="text" name="title" value="<?php echo $property['title']; ?>" required>
            </div>
            <div>
                <label>Description:</label>
                <textarea name="description" required><?php echo $property['description']; ?></textarea>
            </div>
            <div>
                <label>Price:</label>
                <input type="number" name="price" value="<?php echo $property['price']; ?>" required>
            </div>
            <div>
                <label>Address:</label>
                <textarea name="address" required><?php echo $property['address']; ?></textarea>
            </div>
            <div>
                <label>Status:</label>
                <select name="status">
                    <option value="AVAILABLE" <?php echo $property['status'] == 'AVAILABLE' ? 'selected' : ''; ?>>Available</option>
                    <option value="BOOKED" <?php echo $property['status'] == 'BOOKED' ? 'selected' : ''; ?>>Booked</option>
                    <option value="MAINTENANCE" <?php echo $property['status'] == 'MAINTENANCE' ? 'selected' : ''; ?>>Maintenance</option>
                </select>
            </div>
            <div>
                <label>Current Photos:</label>
                <div class="property-photos">
                    <?php while($photo = $photo_result->fetch_assoc()) { ?>
                        <img src="<?php echo $photo['photo_url']; ?>" alt="Property Photo" style="max-width: 200px;">
                    <?php } ?>
                </div>
            </div>
            <div>
                <label>Add More Photos:</label>
                <input type="file" name="photos[]" multiple accept="image/*">
            </div>
            <button type="submit">Update Property</button>
        </form>
    </main>
</body>
</html>
