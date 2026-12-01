<?php

require 'connection.php';

$product_id=$_GET['product_id'];

$sql2="DELETE FROM products WHERE product_id ='$product_id'";

$res=mysqli_query($conn,$sql2);

if($res){
header('location:product.php');



}else{

echo "product not deleted !!";
}



?>