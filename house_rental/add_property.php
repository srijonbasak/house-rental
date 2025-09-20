<?php
include('includes/db_connection.php');
session_start();

// Check if owner is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'OWNER') {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $owner_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $address = $_POST['address'];
    $status = $_POST['status'];

    // Insert property
    $sql = "INSERT INTO properties (owner_id, title, description, price, address, status) 
            VALUES ('$owner_id', '$title', '$description', '$price', '$address', '$status')";
    
    if ($conn->query($sql) === TRUE) {
        $property_id = $conn->insert_id;

        // Handle photo uploads
        if (isset($_FILES['photos'])) {
            $files = $_FILES['photos'];
            
            for ($i = 0; $i < count($files['name']); $i++) {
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
        header('Location: owner_dashboard.php');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Property</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Add New Property</h1>
        <nav>
            <a href="owner_dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <form action="add_property.php" method="POST" enctype="multipart/form-data">
            <div>
                <label>Title:</label>
                <input type="text" name="title" required>
            </div>
            <div>
                <label>Description:</label>
                <textarea name="description" required></textarea>
            </div>
            <div>
                <label>Price:</label>
                <input type="number" name="price" required>
            </div>
            <div>
                <label>Address:</label>
                <textarea name="address" required></textarea>
            </div>
            <div>
                <label>Status:</label>
                <select name="status">
                    <option value="AVAILABLE">Available</option>
                    <option value="MAINTENANCE">Maintenance</option>
                </select>
            </div>
            <div>
                <label>Photos:</label>
                <input type="file" name="photos[]" multiple accept="image/*">
            </div>
            <button type="submit">Add Property</button>
        </form>
    </main>
</body>
</html>
