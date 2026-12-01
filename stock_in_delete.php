<?php

 require 'connection.php';
 
$product_id=$_GET['product_id'];

$sql="DELETE FROM  stock_in WHERE product_id ='$product_id'";

$pass=mysqli_query($conn,$sql);

if ($pass==true) {
    
header('location:stock_in.php');

}

else{

echo "This product is not deleted!!!";
}

?>