<?php
$conn = mysqli_connect("localhost", "root", "", "agroshare");

// 1. Get the Equipment ID from the URL (the ?id=2 part)
$id = $_GET['id'] ?? null;

if (!$id) {
    die("No equipment selected.");
}

// 2. Only process the booking if the "Submit" button was clicked
if (isset($_POST['confirm_booking'])) {
    $user_id = 1; // Temporary placeholder
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Get price from equipment table
    $query = "SELECT price_per_day FROM equipment WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $price = $row['price_per_day'];

    // Calculate total cost (Daily Price * Days)
    $days = (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24);
    $total_cost = $days * $price;

    // Insert into your 'bookings' table
    $sql = "INSERT INTO bookings (user_id, equipment_id, start_date, end_date, total_cost, status) 
            VALUES ('$user_id', '$id', '$start_date', '$end_date', '$total_cost', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Booking Successful!'); window.location='browse.php';</script>";
    }
}
?>

<form method="POST">  <input type="hidden" name="equipment_id" value="<?php echo $data['id']; ?>">
    <input type="hidden" name="equipment_name" value="<?php echo $data['name']; ?>">
    <input type="hidden" name="location" value="<?php echo $data['location']; ?>">
    <input type="hidden" name="image" value="<?php echo $data['image']; ?>">
    <input type="hidden" name="price" value="<?php echo $data['price']; ?>">
    <label>Start Date:</label>
    <input type="date" name="start_date" required>
    <label>End Date:</label>
    <input type="date" name="end_date" required>
    <button type="submit" name="confirm_booking">Confirm Booking</button>
</form>