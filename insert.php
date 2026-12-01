<?php

require 'connection.php';

$productName=$_POST['productName'];

$date=$_POST['date'];

$query="INSERT INTO `products`( `productName`, `date`) VALUES ('$productName','$date')";

$res=mysqli_query($conn,$query);


if ($res) {
    
header('location:product.php');
}
else{

echo"Product is not recorded !!";
}


?>