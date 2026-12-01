<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create_Account</title>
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
height:59vh;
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
    <form action="create.php" method="POST">
        <h3>Create_Account</h3><hr>
        <label for="">Names:
            <input type="text" name="Username" placeholder="Enter username" required>
        </label><br><br>
                <label for="">Passcode:
            <input type="Password" name="Password" placeholder="Enter passcode here!" required>
        </label><br><br>
                <label for="">created_date:
            <input type="date" name="date">
        </label><br><br>
      <button>Create</button>
      <p>if already you have an account click here !! <a href="login.php">login</a></p>
    </form>
</body>
</html>
