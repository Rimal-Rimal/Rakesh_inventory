<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "product_inventory";

$conn = mysqli_connect($host,$user,$pass,$db);

if(!$conn){
    die("Database Connection Failed");
}
?>