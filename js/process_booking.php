<?php
include '../config/db.php';

if (isset($_POST['submit_booking'])) {

    $equipment_id = $_POST['equipment_id'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];

    // Get equipment data
    $eq = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM equipment WHERE id=$equipment_id")
    );

    $days = (strtotime($end) - strtotime($start)) / (60*60*24);
    $total = $days * $eq['price'];

    mysqli_query($conn, "
        INSERT INTO bookings 
        (equipment_id, equipment_name, image, start_date, end_date, location, status, total_cost)
        VALUES (
            '$equipment_id',
            '{$eq['name']}',
            '{$eq['image']}',
            '$start',
            '$end',
            '{$eq['location']}',
            'Active',
            '$total'
        )
    ");

    header("Location: ../history.php");
    exit;
}
?>
