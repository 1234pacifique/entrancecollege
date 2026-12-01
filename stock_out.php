
<?php
require 'connection.php';

if (isset($_POST['save'])) {
    $product_id = $_POST['product_id'];
    $Date = $_POST['Date'];
    $Quantity = $_POST['Quantity'];

    $sql1 = "SELECT SUM(quantity) AS total_in
             FROM stock_in
             WHERE product_id = '$product_id'";

    $result1 = mysqli_query($conn, $sql1);
    if (!$result1) {

        die("Stock In Error: " . mysqli_error($conn));
    }
    $row1 = mysqli_fetch_assoc($result1);
    $total_in = $row1['total_in'] ?? 0;
    $sql2 = "SELECT SUM(`Quantity`) AS total_out
             FROM stock_out
             WHERE product_id = '$product_id'";

    $result2 = mysqli_query($conn, $sql2);
    if (!$result2) {
        die("Stock Out Error: " . mysqli_error($conn));
    }

    $row2 = mysqli_fetch_assoc($result2);

    $total_out = $row2['total_out'] ?? 0;

    $balance = $total_in - $total_out;
    if ($Quantity <= 0) {

        echo "Please enter a valid quantity!";

    } elseif ($Quantity > $balance) {
         
        $message = "Insufficient Stock! Available Quantity: " . $balance;
    } else {
        $sql3 = "INSERT INTO stock_out
                 (product_id, `Date`, `Quantity`)
                 VALUES ('$product_id', '$Date', '$Quantity')";

        if (mysqli_query($conn, $sql3)) {

        echo "Product released successfully!";

        } else {

           echo"check your connection first!!!";

        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <style>
        table{
padding: 20px;
width: 30cm;
border:none;
box-shadow: 0 0 10px;
border-radius:6px;
}
th{
    background: blue;
    color:white;
    padding:8px;
}
input{
width: 6cm;
padding:10px;

}
label{
font-weight:bold;
}
button{
padding: 10px;
width:5cm;
border:none;
color:white;
background: blue;
border-radius:6px;
}
.demo{
   width:6cm;
padding:11px;
 
}
h3{
    color:blue;
    text-transform:capitalize;
}

.delete{
   
    color:blue;

}
.edit{
    
    color:red;
    margin-left:1rem;
}
a{
    text-decoration:none;
    color:white;
    text-transform:capitalize;
}

    </style>

    <title>Stock_Out</title>
</head>
<body>

    <h2 style="color:blue">Stock_out</h2>
    <form method="POST" action="">
     <label>Product Name:</label>
         <select name="product_id" required  class="demo">

            <option value="">Select Product</option>

            <?php
            $sql = "SELECT * FROM products";
            $result = mysqli_query($conn, $sql);
            if (!$result) {
                die("Product Error: " . mysqli_error($conn));
            }
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <option value="<?php echo $row['product_id']; ?>">
                    <?php echo htmlspecialchars($row['productName']); ?>
                </option>
            <?php
            }
            ?>
        </select>

        <label>Date:
        <input type="date" name="Date" required></label>
 <label>Quantity:

        <input type="number"
               name="Quantity"
               min="0.01"
               step="0.01"
               required placeholder="Enter Quantity here !!"></label>

<button type="submit" name="save">Release Product</button>
</form><br>
 <button><a href="dashboard.php">Back on Dashboard</a></button>
<br><br>
<table border="1">

<h3 >Table Shows product_Released Out</h3><br><br>
    <tr>
        <th>Product_Id</th>
        <th>Date</th>
        <th>Quantity</th>
        <th>Status</th>
    </tr>
    <?php
    require 'connection.php';

    $sql ="SELECT * FROM  stock_out";

    $res=mysqli_query($conn,$sql);

    while ($row=mysqli_fetch_assoc($res)) {

    ?>

    <tr>
        <td><?php echo $row['product_id'];?></td>
        <td><?php echo $row['Date']; ?></td>
        <td><?php echo $row['Quantity'];?></td>
        <td>
            <a href="delete.php?product_id=<?php echo $row['product_id'];?>" class="delete">Delete</a>
            <a href="update_out.php?product_id=<?php echo $row['product_id'];?> "class="edit">Modify</a>
        </td>
    </tr>
    <?php
    } 
    ?>
</table>
</body>
</html>

<?php
mysqli_close($conn);
?>
