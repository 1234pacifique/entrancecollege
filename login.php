
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login_page_for</title>
</head>

<style>
h3{
text-align:center;
font-size:30px;
text-transform:capitalize;
}
form{
box-shadow:0 0 10px;
border-radius:12px;
width: 100vh;
height:57vh;
margin-left:18rem;
margin-top:3cm;
}
label{
text-transform:capitalize;
font-weight:bold;
margin-left:2rem;
}

input{
    width: 20rem;
    padding: 10px;
}
button{
width: 20rem;
padding: 10px;
margin-left:7rem;
border:none;
background:blue;
border-radius:6px;
color:white;
font-weight:bold;
text-transform:capitalize;

}
p{
    text-align:center;
}

</style>
<body>
<form action="logged.php" method="POST">
<h3>Saint_Marc_Login</h3><hr><br>
<label for="">Username:
    <input type="text" name="Username" placeholder="Enter Username or (Reg_Number)25rp...." required><br><br>
</label>
<label for="">Password:
    <input type="Password" name="Password" placeholder="Enter valid passcode" required><br><br>
</label>

<button>login</button>

<p>
if you don't have an account! click here 
<a href="signup.php">sign_up</a>
</p>
</form>
</body>
</html>
