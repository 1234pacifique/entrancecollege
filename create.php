
<?php
require 'connection.php';

$Username=$_POST['Username'];
$Password=$_POST['Password'];
$date=$_POST['date'];


$sql1="INSERT INTO users (Username, Password, date)
 VALUES ( '$Username', '$Password', '$date')";

 $res=mysqli_query($conn,$sql1);

 if ($res==true) {

    header('location:login.php');
 }
 else{

 echo "Account not created now !!!";
 }

?>