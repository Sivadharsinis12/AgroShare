    <?php
// hide warnings
error_reporting(0);
ini_set('display_errors', 0);

// DB connection
$conn = new mysqli("localhost", "root", "", "agroshare");
if ($conn->connect_error) {
    die("Database connection failed");
}

// get active bookings with equipment details
$sql = "SELECT b.*, e.image AS equipment_image, e.name AS equipment_name, e.location AS equipment_location FROM bookings b JOIN equipment e ON b.equipment_id = e.id WHERE b.status='active' ORDER BY b.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>History | AgroShare</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            margin: 0;
        }

        /* TOP NAV */
        .top-nav {
            display: flex;
            align-items: center;
            padding: 15px 40px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #16a34a;
        }

        .menu {
            list-style: none;
            display: flex;
            gap: 30px;
            margin-left: auto;
        }

        .menu a {
            text-decoration: none;
            font-weight: 600;
            color: #64748b;
            padding-bottom: 5px;
        }

        .menu a.active {
            color: #16a34a;
            border-bottom: 3px solid #16a34a;
        }

        /* PAGE */
        .container {
            max-width: 1100px;
            margin: 40px auto;
        }

        h1 {
            margin-bottom: 5px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .left {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .left img {
            width: 140px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
        }

        .badge {
            display: inline-block;
            background: #dcfce7;
            color: #16a34a;
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 20px;
            margin-bottom: 6px;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-green {
            background: #22c55e;
            color: #fff;
        }

        .btn-gray {
            background: #f1f5f9;
        }
    </style>
</head>

<body>

<!-- NAV BAR -->
<div class="top-nav">
    <div class="logo">AgroShare</div>
    <ul class="menu">
        <li><a href="browse.php">Browse</a></li>
        <li><a href="equipment.php">Equipment</a></li>
        <li><a href="history.php" class="active">History</a></li>
    </ul>
</div>

<!-- CONTENT -->
<div class="container">
    <h1>Equipment Usage History</h1>
    <p>Track and manage your agricultural machinery rentals.</p>

    <?php while($row = $result->fetch_assoc()) { ?>
        <div class="card">
            <div class="left">
                <img src="images/<?php echo urlencode($row['equipment_image']); ?>" alt="Equipment" onerror="this.src='images/placeholder.jpeg'">
                <div>
                    <span class="badge">Active</span>
                    <h3><?php echo $row['equipment_name']; ?></h3>
                    <p>📅 <?php echo $row['start_date']; ?> → <?php echo $row['end_date']; ?></p>
                    <p>📍 <?php echo $row['equipment_location']; ?></p>

                    <button class="btn btn-green">Manage Booking</button>
                    <button class="btn btn-gray">Contact Owner</button>
                </div>
            </div>

            <div>
                <strong>TOTAL COST</strong>
                <h2>₹<?php echo $row['total_cost']; ?></h2>
            </div>
        </div>
    <?php } ?>
</div>

</body>
</html>
