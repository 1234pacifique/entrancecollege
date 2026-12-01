
<?php
include 'connection.php';

$message = "";
$sql = "SELECT product_id, productName
        FROM products
        ORDER BY productName ASC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Product retrieval error: " . mysqli_error($conn));
}

if (isset($_POST['save'])) {

    $product_id = $_POST['product_id'];
    $date = $_POST['date'];
    $Quantity = $_POST['Quantity'];
    $Unit_Price = $_POST['Unit_Price'];
    $Total_price = $Quantity * $Unit_Price;
    $insert = "INSERT INTO stock_in
    (product_id, `date`, Quantity, Unit_Price, Total_price)
    VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $insert);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "isddd",
            $product_id,
            $date,
            $Quantity,
            $Unit_Price,
            $Total_price
        );

        if (mysqli_stmt_execute($stmt)) {

            $message = "Stock successfully recorded!";

        } else {

            $message = "Error: " . mysqli_stmt_error($stmt);

        }

        mysqli_stmt_close($stmt);

    } else {

        $message = "Preparation error: " . mysqli_error($conn);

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
    padding: 8px;
}
input{
width: 10cm;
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
   width: 10.6cm;
padding:11px;
 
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
    <title>Stock In</title>
</head>


<body>

    <h2 style="color:blue">Record Stock In</h2>

    <p>
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST" action="">
        <label>Product Name:</label><br>
        <select name="product_id" required class="demo">

            <option value="">-- Select Product --</option>

            <?php
            while ($row = mysqli_fetch_assoc($result)) {
            ?>

                <option value="<?php echo $row['product_id']; ?>">

                    <?php echo htmlspecialchars($row['productName']); ?>

                </option>

            <?php
            }
            ?>

        </select>

        <br><br>
        <label>Date:</label><br>

        <input type="date" name="date" required >

        <br><br>
        <label>Quantity:</label><br>

        <input type="number"
               name="Quantity"
               step="0.01"
               min="0.01"
               required placeholder="Enter QUantity here!!">

        <br><br>
        <label>Unity Price:</label><br>

        <input type="number"
               name="Unit_Price"
               step="0.01"
               min="0"
               required placeholder="Enter Unity_price  here!!">

        <br><br>
        <button type="submit" name="save">
            Save Stock In
        </button>
       <button><a href="dashboard.php">Back on Dashboard</a></button>
    </form>
<br><br>
<table border="1">
<tr>
<th>product_id</th>
<th>Date</th>
<th>Quantity</th>
<th>Unit_Price</th>
<th>Total_Price</th>
<th cols="2">Status</th>
</tr>
<?php

require 'connection.php';

$sql="SELECT * FROM stock_in";
$res=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($res)){


?>

<tr>
    <td><?php echo $row['product_id'];?></td>
    <td><?php echo $row['date'];?></td>
    <td><?php echo $row['Quantity'];?></td>
    <td><?php echo $row['Unit_Price'];?></td>
    <td><?php echo $row['Total_price'];?></td>
    <td >
        <a href="stock_in_delete.php?product_id=<?php echo $row['product_id'];?>" class="delete">Delete</a>
        <a href="update.php?product_id=<?php echo $row['product_id'];?>"  class="edit">Edit</a>
    </td>
  
</tr>

<?php

}
?>
    </table>

</body>
</html>
