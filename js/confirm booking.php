<?php
include 'db.php'; // your DB connection

$equipment_id   = $_POST['equipment_id'];
$name           = $_POST['equipment_name'];
$location       = $_POST['location'];
$image          = $_POST['image'];
$start_date     = $_POST['start_date'];
$end_date       = $_POST['end_date'];
$price          = $_POST['price'];

$days = (strtotime($end_date) - strtotime($start_date)) / 86400;
$total_cost = $days * $price;

$sql = "INSERT INTO bookings 
(equipment_id, equipment_name, location, image, start_date, end_date, status, total_cost)
VALUES 
('$equipment_id','$name','$location','$image','$start_date','$end_date','active','$total_cost')";

mysqli_query($conn, $sql);

// ✅ Redirect to history page
header("Location: history.php");
exit;
