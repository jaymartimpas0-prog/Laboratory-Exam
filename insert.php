<?php

include 'config.php';

$product = $_POST['product_name'];
$category = $_POST['category'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$supplier = $_POST['supplier'];

$sql = "INSERT INTO products(product_name,category,price,quantity,supplier)
VALUES('$product','$category','$price','$quantity','$supplier')";

mysqli_query($conn,$sql);

header("Location:index.php");

?>