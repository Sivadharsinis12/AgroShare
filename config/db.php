<?php
$conn = mysqli_connect("localhost", "root", "", "agroshare");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
