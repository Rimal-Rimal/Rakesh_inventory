<?php
include "db.php";

$username = "admin";
$password = "admin123";

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO admins (username,password)
        VALUES ('$username','$hash')";

if(mysqli_query($conn,$sql)){
    echo "Admin Created Successfully";
}else{
    echo "Error: " . mysqli_error($conn);
}
?>