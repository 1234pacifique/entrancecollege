
<?php
include 'connection.php';

$report_date = date('Y-m-d');

if (isset($_POST['search'])) {
    $report_date = $_POST['report_date'];
}
$sql_in = "SELECT products.productName,
                  stock_in.Quantity,
                  stock_in.Unit_Price,
                  stock_in.Total_price,
                  stock_in.date
           FROM stock_in
           INNER JOIN products
           ON stock_in.product_id = products.product_id
           WHERE DATE(stock_in.date) = '$report_date'";

$result_in = mysqli_query($conn, $sql_in);


$sql_out = "SELECT products.productName,
                   stock_out.Quantity,
                   stock_out.Date
            FROM stock_out
            INNER JOIN products
            ON stock_out.product_id = products.product_id
            WHERE DATE(stock_out.Date) = '$report_date'";

$result_out = mysqli_query($conn, $sql_out);

// TOTAL STOCK IN
$sql_total_in = "SELECT SUM(Quantity) AS total_in,
                        SUM(Total_price) AS total_price
                 FROM stock_in
                 WHERE DATE(date) = '$report_date'";

$result_total_in = mysqli_query($conn, $sql_total_in);
$row_in = mysqli_fetch_assoc($result_total_in);

$total_in = $row_in['total_in'] ?? 0;
$total_price = $row_in['Total_price'] ?? 0;

// TOTAL STOCK OUT
$sql_total_out = "SELECT SUM(Quantity) AS total_out
                  FROM stock_out
                  WHERE DATE(Date) = '$report_date'";

$result_total_out = mysqli_query($conn, $sql_total_out);
$row_out = mysqli_fetch_assoc($result_total_out);

$total_out = $row_out['total_out'] ?? 0;

$remaining = $total_in - $total_out;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daily Reports</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        h2, h3 {
            color:blue;
        }

        .summary {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 20px 0;
        }

        .card {
            background: #e8eef5;
            padding: 15px;
            flex: 1;
            min-width: 150px;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background:blue;
            color: white;
        }

        input, button {
            padding: 9px;
        }

        button {
            background:blue;
            color: white;
            border: none;
            cursor: pointer;
        }

        @media print {
            form, .print-button {
                display: none;
            }
        }
        a{
    text-decoration:none;
    color:white;
    text-transform:capitalize;
}
    </style>
</head>

<body>

<div class="container">
    <h3>DAILY STOCK REPORT</h3>

    <form method="POST">

        <label>Select Date:</label>

        <input type="date" name="report_date"
               value="<?php echo htmlspecialchars($report_date); ?>"
               required>

        <button type="submit" name="search">Search Report</button><br><br>

    </form>

    <button class="print-button" onclick="window.print()">
        Print Report
    </button>
    <button><a href="dashboard.php">Back on Dashboard</a></button>
    <h3>Report Date: <?php echo htmlspecialchars($report_date); ?></h3>

    <div class="summary">

        <div class="card">
            <h4>Total Stock In</h4>
            <h2><?php echo $total_in; ?></h2>
        </div>

        <div class="card">
            <h4>Total Stock Out</h4>
            <h2><?php echo $total_out; ?></h2>
        </div>

        <div class="card">
            <h4>Daily Net Movement</h4>
            <h2><?php echo $remaining; ?></h2>
        </div>

        <div class="card">
            <h4>Total Purchase Value</h4>
            <h2><?php echo number_format((float)$total_price, 2); ?></h2>
        </div>

    </div>

    <h3>1. STOCK IN RECORDS</h3>

    <table>

        <tr>
            <th>No</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Unity Price</th>
            <th>Total Price</th>
            <th>Date</th>
        </tr>

        <?php
        $number = 1;

        if ($result_in && mysqli_num_rows($result_in) > 0) {

            while ($row = mysqli_fetch_assoc($result_in)) {
        ?>

        <tr>
            <td><?php echo $number++; ?></td>
            <td><?php echo htmlspecialchars($row['productName']); ?></td>
            <td><?php echo $row['Quantity']; ?></td>
            <td><?php echo $row['Unit_Price']; ?></td>
            <td><?php echo $row['Total_price']; ?></td>
            <td><?php echo htmlspecialchars($row['date']); ?></td>
        </tr>

        <?php
            }

        } else {
            echo "<tr><td colspan='6'>No stock-in records found for this date.</td></tr>";
        }
        ?>

    </table>

    <h3>2. STOCK OUT RECORDS</h3>

    <table>

        <tr>
            <th>No</th>
            <th>Product Name</th>
            <th>Quantity Released</th>
            <th>Date</th>
        </tr>

        <?php
        $number = 1;

        if ($result_out && mysqli_num_rows($result_out) > 0) {

            while ($row = mysqli_fetch_assoc($result_out)) {
        ?>

        <tr>
            <td><?php echo $number++; ?></td>
            <td><?php echo htmlspecialchars($row['productName']); ?></td>
            <td><?php echo $row['Quantity']; ?></td>
            <td><?php echo htmlspecialchars($row['Date']); ?></td>
        </tr>

        <?php
            }

        } else {
            echo "<tr><td colspan='4'>No stock-out records found for this date.</td></tr>";
        }
        ?>

    </table>

</div>

</body>
</html>
