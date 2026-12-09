<?php
session_start();

$conn = new mysqli("localhost", "root", "", "sunnyspot");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id']))
{
    $id = $_GET['id'];

    $stmt = $conn->prepare(
        "DELETE FROM cabin WHERE cabinID = ?"
    );

    $stmt->bind_param("i", $id);

    $stmt->execute();

    header("Location: delateCabin.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Cabin</title>
</head>
<body>

<h1>Choose a Cabin to Delete</h1>

<p>
    <a href="admin.Menu.php">Back to Admin Menu</a>
</p>

<hr>

<?php

$result = $conn->query(
    "SELECT * FROM cabin ORDER BY cabinType"
);

while($row = $result->fetch_assoc())
{
?>

<p>

    <?php echo $row['cabinType']; ?>

    <a href="delateCabin.php?id=<?php echo $row['cabinID']; ?>"
       onclick="return confirm('Delete this cabin?');">
       DELETE
    </a>

</p>

<?php
}
?>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Cabin</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            margin:30px;
        }

        .cabin{
            margin-bottom:15px;
        }

        .delete-btn{
            color:red;
            margin-left:20px;
            text-decoration:none;
            font-weight:bold;
        }

    </style>

</head>
</html>