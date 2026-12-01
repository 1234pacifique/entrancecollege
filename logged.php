
<?php

session_start();

require 'connection.php';

$username = $_POST['Username'];
$Password = $_POST['Password'];

$sql = "SELECT * FROM users WHERE Username='$username' AND Password='$Password'";

$result = mysqli_query($conn, $sql);

$row = mysqli_num_rows($result);

if ($row > 0) {

    $_SESSION['Username'] = $username;

    echo "Login successfully!!!";

    header("Location: dashboard.php");
    exit();

} else {

    echo "username or passcode is incorrect";

}

?>
