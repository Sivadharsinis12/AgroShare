<?php
// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "agroshare");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// GET EQUIPMENT ID
$id = isset($_GET['id']) ? $_GET['id'] : 1;

// FETCH EQUIPMENT
$sql = "SELECT * FROM equipment WHERE id = $id";
$result = $conn->query($sql);
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $data['name']; ?> - AgroShare</title>

    <style>
        /* NAVBAR */
        .navbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:18px 60px;
            background:#f7faf7;
            border-bottom:1px solid #ddd;
        }

        .logo{
            font-weight:700;
            color:#16a34a;
            font-size:20px;
        }

        .nav-links a{
            margin:0 15px;
            text-decoration:none;
            color:#222;
            font-size:14px;
        }

        .nav-actions a{
            margin-left:15px;
            text-decoration:none;
            font-size:14px;
        }

        .btn-green{
            background:#22c55e;
            color:#000;
            padding:10px 18px;
            border-radius:8px;
            font-weight:600;
        }

        .top-nav {
            display: flex;
            align-items: center;
            padding: 15px 40px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            font-family: sans-serif;
        }

        .top-nav .logo {
            font-size: 22px;
            font-weight: bold;
            color: #16a34a;
        }

        .top-nav .menu {
            list-style: none;
            display: flex;
            gap: 30px;
            margin-left: auto;
        }

        .top-nav .menu li a {
            text-decoration: none;
            font-weight: 600;
            color: #64748b;
            padding-bottom: 5px;
        }

        .top-nav .menu li a:hover {
            color: #16a34a;
        }

        .top-nav .menu li a.active {
            color: #16a34a;
            border-bottom: 3px solid #16a34a;
        }
    </style>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f9fafb;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
        }

        /* MAIN LAYOUT */
        .equipment-layout {
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }

        /* LEFT SIDE */
        .left {
            flex: 2;
        }

        .main-img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 16px;
        }

        .title-box {
            margin-top: -80px;
            padding: 20px;
            color: white;
        }

        .title-box h1 {
            margin: 0;
        }

        /* THUMBNAILS */
        .thumbs {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .thumbs img {
            width: 90px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #ddd;
            cursor: pointer;
        }

        /* DESCRIPTION */
        .description {
            margin-top: 20px;
            background: white;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        /* TECH SPECS */
        .specs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .spec-box {
            background: white;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        /* RIGHT SIDE */
        .right {
            flex: 1;
            position: sticky;
            top: 20px;
        }

        .card {
            background: #eaffea;
            padding: 20px;
            border-radius: 16px;
        }

        .price {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .total-cost {
            font-size: 20px;
            font-weight: bold;
            color: #22c55e;
            margin-top: 10px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .location {
            background: #f1f5f9;
            padding: 10px;
            border-radius: 8px;
            margin-top: 5px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            background: #22c55e;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
        }

        /* RENTAL PROCESS FLOW */
        .process-flow {
            margin-top: 20px;
            background: white;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        .process-flow ol {
            padding-left: 20px;
        }

        .process-flow li {
            margin-bottom: 8px;
        }

        /* MOBILE */
        @media(max-width: 900px) {
            .equipment-layout {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
<nav class="top-nav">
    <div class="logo">AgroShare</div>

    <ul class="menu">
        <li><a href="browse.php" >Browse</a></li>
        <li><a href="equipment.php" class="active">Equipment</a></li>
        <li><a href="history.php">History</a></li>
    </ul>
</nav>


<div class="container">

    <!-- IMAGE + RENTAL -->
    <div class="equipment-layout">

        <!-- LEFT -->
        <div class="left">
            <img src="images/<?php echo $data['image']; ?>" class="main-img">

            <div class="title-box">
                <h1><?php echo $data['name']; ?></h1>
                <p>📍 <?php echo $data['location']; ?> • Verified Owner</p>
            </div>

            <!-- SMALL IMAGES -->
            <div class="thumbs">
                <img src="images/t7-1.jpeg" onclick="changeMainImage(this.src)">
                <img src="images/t7-2.jpeg" onclick="changeMainImage(this.src)">
                <img src="images/t7-3.jpeg" onclick="changeMainImage(this.src)">
                <img src="images/t7-4.jpeg" onclick="changeMainImage(this.src)">
            </div>

            <!-- DESCRIPTION -->
            <div class="description">
                <h2>Description</h2>
                <p><?php echo $data['description']; ?></p>
            </div>

            <!-- TECH SPECS -->
            <div class="specs">
                <div class="spec-box"><b>Horsepower</b><br><?php echo $data['horsepower']; ?></div>
                <div class="spec-box"><b>Fuel Type</b><br><?php echo $data['fuel_type']; ?></div>
                <div class="spec-box"><b>Max Speed</b><br><?php echo $data['max_speed']; ?></div>
                <div class="spec-box"><b>Weight</b><br><?php echo $data['weight']; ?></div>
                <div class="spec-box"><b>Drive Type</b><br><?php echo $data['drive_type']; ?></div>
                <div class="spec-box"><b>Availability</b><br>Available</div>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="right">
            <div class="card">
                <div class="price">₹<?php echo $data['price']; ?> / day</div>

                <form action="js/process_booking.php" method="POST">
                    <input type="hidden" name="equipment_id" value="<?php echo $id; ?>">

                    <label>Rental Duration</label>
                    <label>Pickup Date</label>
                    <input type="date" name="start_date" id="start_date" required onchange="calculateTotal()">

                    <label>Return Date</label>
                    <input type="date" name="end_date" id="end_date" required onchange="calculateTotal()">

                    <label>Pickup / Usage Location</label>
                    <div class="location">📍 <?php echo $data['location']; ?></div>

                    <div class="total-cost" id="total-cost">Total Cost: ₹0</div>

                    <button type="submit" name="submit_booking">Confirm Booking</button>
                </form>
            </div>

            <!-- RENTAL PROCESS FLOW -->
            <div class="process-flow">
                <h3>Rental Process Flow</h3>
                <ol>
                    <li>Select pickup and return dates</li>
                    <li>Review total cost and location</li>
                    <li>Confirm booking</li>
                    <li>Receive confirmation and payment details</li>
                    <li>Pickup equipment on scheduled date</li>
                    <li>Return equipment and complete rental</li>
                </ol>
            </div>
        </div>

    </div>

</div>

    <script>
        function changeMainImage(src) {
            document.querySelector('.main-img').src = src;
        }

        function calculateTotal() {
            const startDate = new Date(document.getElementById('start_date').value);
            const endDate = new Date(document.getElementById('end_date').value);
            const pricePerDay = <?php echo $data['price']; ?>;

            if (startDate && endDate && endDate > startDate) {
                const timeDiff = endDate - startDate;
                const days = Math.ceil(timeDiff / (1000 * 3600 * 24));
                const total = days * pricePerDay;
                document.getElementById('total-cost').innerText = 'Total Cost: ₹' + total;
            } else {
                document.getElementById('total-cost').innerText = 'Total Cost: ₹0';
            }
        }
    </script>
</body>
</html>
