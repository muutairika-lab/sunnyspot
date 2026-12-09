<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin.Menu.php");
    exit();
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Admin Menu</title>
</head>

<body>

<div style="margin-left:30px">

<h1>Admin Menu</h1>

<p><a href="insertCabin.php">Insert a new cabin</a></p>

<p><a href="updateCabin.php">Update a cabin</a></p>

<p><a href="delateCabin.php">Delete a cabin</a></p>

<p><a href="admin.logout.php">Logout</a></p>

</div>

</body>
</html>