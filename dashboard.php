<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
<h1>Welcome, <?php echo $_SESSION['admin']; ?> 👋</h1>
<p>You are logged in as Admin</p>
<a href="logout.php" class="logout">Logout</a>
</div>

</body>
</html>