<?php
$connection = new mysqli("localhost", "root", "", "card");

// check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$name = $_POST['name'];
$course = $_POST['course'];
$year = $_POST['year'];

$library_id = "LIB-" . rand(1000, 9999);

// FIX: lowercase 'photo'
$photo = $_FILES['photo']['name'];
$tmp_name = $_FILES['photo']['tmp_name'];

// move file
move_uploaded_file($tmp_name, "uploads/" . $photo);

// FIX: use year_level
$connection->query("INSERT INTO members (name, course, year_level, library_id, photo) 
VALUES ('$name', '$course', '$year', '$library_id', '$photo')");

header("Location: index.php");
?>