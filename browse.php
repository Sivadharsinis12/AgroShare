<?php
// Database connection - update with your actual credentials
$conn = mysqli_connect("localhost", "root", "", "agroshare");

// Fetching only valid equipment records
$query = "SELECT * FROM equipment WHERE name IS NOT NULL AND name != ''";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Browse Equipment</title>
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
    </style>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
        
        /* Grid Container: Keeps cards from overlapping */
        .equipment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }.top-nav {
    display: flex;
    align-items: center;
    padding: 15px 40px;
    background: #ffffff;
    border-bottom: 1px solid #e5e7eb;
    font-family: sans-serif;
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

.menu li a {
    text-decoration: none;
    font-weight: 600;
    color: #64748b;
    padding-bottom: 5px;
}

.menu li a:hover {
    color: #16a34a;
}

.menu li a.active {
    color: #16a34a;
    border-bottom: 3px solid #16a34a;
}


        /* Card Styling: Fixed height/width removed to allow growth */
        .equipment-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            border: 1px solid #ddd;
        }

        /* IMAGE FIX: This stops the overlapping and uneven sizes */
        .equipment-card img {
            width: 100%;
            height: 200px;      /* Consistent height */
            object-fit: cover;   /* Crops perfectly */
            display: block;
        }

        .card-content { padding: 15px; }
        .card-content h3 { margin: 0 0 10px; color: #333; }
        .price { color: #2ecc71; font-weight: bold; font-size: 1.1em; }

        .book-btn {
            display: block;
            background: #2ecc71;
            color: white;
            text-align: center;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="hero">
    <h1>Available Machinery</h1>
</div>
<nav class="top-nav">
    <div class="logo">AgroShare</div>

    <ul class="menu">
        <li><a href="browse.php" class="active">Browse</a></li>
        <li><a href="equipment.php">Equipment</a></li>
        <li><a href="history.php">History</a></li>
    </ul>
</nav>

<div class="equipment-grid">
    <?php 
    // This loop only runs if there is actual data
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) { 
    ?>
        <div class="equipment-card">
            <img src="images/<?php echo $row['image']; ?>" alt="Equipment">
            
            <div class="card-content">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p class="price">₹<?php echo $row['price_per_day']; ?>/day</p>
                <a href="equipment.php?id=<?php echo $row['id']; ?>" class="book-btn">Book Equipment</a>
            </div>
        </div>
    <?php 
        }
    } else {
        echo "<p>No equipment found.</p>";
    }
    ?>
</div>

</body>
</html>