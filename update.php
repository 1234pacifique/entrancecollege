
<?php
include 'connection.php';

$product_id = $_GET['product_id'];

$sql = "SELECT * FROM stock_in WHERE product_id='$product_id'";
$result = mysqli_query($conn, $sql);

$row =mysqli_fetch_assoc($result);

if (!$row) {
    die("Stock record not found!");
}

if (isset($_POST['update'])) {

    $product_id = $_POST['product_id'];
    $Date = $_POST['Date'];
    $Quantity = $_POST['Quantity'];
    $Unit_Price = $_POST['Unit_Price'];

 
    $Total_price = $Quantity * $Unit_Price;

    $sql = "UPDATE stock_in SET
            product_id='$product_id',
            Date='$Date',
            Quantity='$Quantity',
            Unit_Price='$Unit_Price',
            Total_price='$Total_price'
            WHERE product_id='$product_id'";

    $update = mysqli_query($conn, $sql);

    if ($update) {
        echo "Stock updated successfully!";
        header("refresh:2;url=stock_in.php");
        exit();
    } else {
        echo "Error updating stock: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Stock</title>
</head>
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
<body>

<h2 style="color:blue">Update Stock In</h2>

<form method="POST">

    <label>Product</label><br>

    <select name="product_id" required class="demo">

        <?php
        $products = mysqli_query($conn, "SELECT * FROM products");

        while ($p = mysqli_fetch_assoc($products)) {
        ?>

        <option value="<?php echo $p['product_id']; ?>"
        <?php
        if ($p['product_id'] == $row['product_id']) {
            echo "selected";
        }
        ?>>
            <?php echo $p['productName']; ?>
        </option>

        <?php } ?>

    </select>

    <br><br>

    <label>Date</label><br>
    <input type="date" name="date"
    value="<?php echo $row['date']; ?>">

    <br><br>

    <label>Quantity</label><br>
    <input type="number" name="Quantity"
    value="<?php echo $row['Quantity']; ?>">

    <br><br>

    <label>Unity Price</label><br>
    <input type="number" step="0.01" name="Unit_Price"
    value="<?php echo $row['Unit_Price']; ?>" required>

    <br><br>

    <button type="submit" name="update">Update Stock</button>

</form>

</body>
</html>
