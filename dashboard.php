
<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['Username'])) {
    header("Location: login.php");
    exit();
}

$sql_products = "SELECT COUNT(*) AS total_products FROM products";
$result_products = mysqli_query($conn, $sql_products);
$row_products = mysqli_fetch_assoc($result_products);
$total_products = $row_products['total_products'];

$sql_in = "SELECT SUM(quantity) AS total_in,
                  SUM(Total_price) AS total_value
           FROM stock_in";

$result_in = mysqli_query($conn, $sql_in);
$row_in = mysqli_fetch_assoc($result_in);

$total_in = $row_in['total_in'] ?? 0;
$total_value = $row_in['total_value'] ?? 0;

$sql_out = "SELECT SUM(Quantity) AS total_out
            FROM stock_out";
$result_out = mysqli_query($conn, $sql_out);
$row_out = mysqli_fetch_assoc($result_out);

$total_out = $row_out['total_out'] ?? 0;

$remaining = $total_in - $total_out;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Saint Marc Dashboard</title>

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f4f7;
        }

        .header {
            margin-top:3rem,auto;
            background:blue;
            color: white;
            text-align: center;
        }

        .header h2 {
            margin: 0;
        }

        .welcome {
            background: white;
            padding: 15px;
            margin: 20px;
            border-radius: 6px;
        }

        .container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            flex: 1;
            min-width: 180px;
            border-radius: 8px;
            box-shadow: 0 0 5px #ccc;
        }

        .card h3 {
            color: blue;
        }

        .card h2 {
            color:blue;
        }

        .menu {
            background: white;
            margin: 20px;
            padding: 20px;
            border-radius: 8px;
        }

        .menu a {
            display: inline-block;
            background:blue;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            margin: 8px;
            border-radius: 5px;
        }

        .menu a:hover {
              background:red;
        }

        .logout {
            background: #c0392b !important;
        }

        .footer {
            text-align: center;
            padding: 15px;
            color: blue;
        }

    </style>
</head>

<body>

    <div class="header"><br>
        <h2>SAINT MARC_STOCK_MANAGEMENT SYSTEM</h2>
    </div>

    <div class="welcome">
        <h3>
            Welcome,
            <?php echo htmlspecialchars($_SESSION['Username']); ?>!
        </h3>
    </div>

    <div class="container">

        <div class="card">
            <h3>Total Products</h3>
            <h2><?php echo $total_products; ?></h2>
        </div>

        <div class="card">
            <h3>Total Stock In</h3>
            <h2><?php echo $total_in; ?></h2>
        </div>

        <div class="card">
            <h3>Total Stock Out</h3>
            <h2><?php echo $total_out; ?></h2>
        </div>

        <div class="card">
            <h3>Remaining Stock</h3>
            <h2><?php echo $remaining; ?></h2>
        </div>

        <div class="card">
            <h3>Total Stock Value</h3>
            <h2><?php echo number_format((float)$total_value, 2); ?></h2>
        </div>

    </div>

    <div class="menu">

        <h3 style="color:blue">System Management</h3>

        <a href="product.php">+Add Products</a>

        <a href="stock_in.php">Stock In</a>

        <a href="stock_out.php">Stock Out</a>

        <a href="daily_report.php">Daily Reports</a>

        <a href="logout.php" class="logout">Logout</a>

    </div>

    <div class="footer">
        <p>

        <marquee behavior="" direction=""> &copy; 2026 25RP00811_IT_YEAR 2A</marquee>
        </p>
    </div>

</body>
</html>
