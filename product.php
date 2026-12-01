<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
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

label{
    text-transform:capitalize;
    font-weight:bold;
}
a{
    color:white;
    text-decoration:none;
}
    </style>
</head>
<body>
    <form action="insert.php" method="POST">
<h2 style="color:blue">Production</h2>

<label for="">productName:

    <input type="text" name="productName" placeholder="Enter product_Name" require> 
</label>
<label for="">Time_recorded:
    <input type="date" name="date"> 
</label>
     <button>Save</button>
    </form><br>
    <button><a href="dashboard.php">Back on Dashboard</a></button>
<br><br>
    <table border = "1">
        <tr>
            <th>Prod_id</th>
            <th>product_Name</th>
            <th>Time_recorded</th>
            <th>Status</th>
        </tr>
        <?php
        require 'connection.php';

        $product="SELECT * FROM products";

        $res=mysqli_query($conn,$product);

        while($row=mysqli_fetch_assoc($res)){
        
        ?>
        <tr>
            <td><?php echo $row['product_id'];?></td>
            <td><?php echo $row['productName'];?></td>
            <td><?php echo $row['date'];?></td>
            <td><a href="delete_product.php?product_id=<?php echo $row['product_id'];?>" class="delete">Delete</a></td>

        </tr>

        <?php
        }
        
        ?>
    </table>
</body>
</html>