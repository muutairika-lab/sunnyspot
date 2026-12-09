<?php
session_start();

$conn = new mysqli("localhost", "root", "", "sunnyspot");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* UPDATE RECORD */

if(isset($_POST['update']))
{
    $id = $_POST['cabinID'];
    $name = $_POST['cabinType'];
    $ppn = $_POST['pricePerNight'];
    $ppw = $_POST['pricePerWeek'];
    $desc = $_POST['cabinDescription'];

    $sql = "UPDATE cabin
            SET cabinType=?,
                pricePerNight=?,
                pricePerWeek=?,
                cabinDescription=?
            WHERE cabinID=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "siisi",
        $name,
        $ppn,
        $ppw,
        $desc,
        $id
    );

    $stmt->execute();

    echo "<p style='color:green'>Cabin updated successfully!</p>";
}

/* LOAD SELECTED CABIN */

$editCabin = null;

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $stmt = $conn->prepare(
        "SELECT * FROM cabin WHERE cabinID=?"
    );

    $stmt->bind_param("i",$id);
    $stmt->execute();

    $result = $stmt->get_result();

    $editCabin = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Cabin</title>

<style>

body{
    margin:30px;
    font-family:Arial;
}

table{
    border-collapse:collapse;
}

td{
    padding:8px;
}

</style>

</head>
<body>

<h1>Update Cabin</h1>

<p>
<a href="admin.Menu.php">Back to Admin Menu</a>
</p>

<hr>

<h2>Select Cabin To Edit</h2>

<?php

$result = $conn->query("SELECT * FROM cabin");

while($row = $result->fetch_assoc())
{
    echo "<p>";

    echo $row['cabinType'];

    echo " ";

    echo "<a href='updateCabin.php?id=" .
         $row['cabinID'] .
         "'>Edit</a>";

    echo "</p>";
}

?>

<hr>

<?php if($editCabin){ ?>

<h2>Edit Cabin Details</h2>

<form method="post">

<input
type="hidden"
name="cabinID"
value="<?php echo $editCabin['cabinID']; ?>">

<table>

<tr>
<td>Cabin Name</td>
<td>
<input
type="text"
name="cabinType"
value="<?php echo $editCabin['cabinType']; ?>">
</td>
</tr>

<tr>
<td>Price Per Night</td>
<td>
<input
type="text"
name="pricePerNight"
value="<?php echo $editCabin['pricePerNight']; ?>">
</td>
</tr>

<tr>
<td>Price Per Week</td>
<td>
<input
type="text"
name="pricePerWeek"
value="<?php echo $editCabin['pricePerWeek']; ?>">
</td>
</tr>

<tr>
<td>Description</td>
<td>
<textarea
name="cabinDescription"
rows="4"
cols="40"><?php echo $editCabin['cabinDescription']; ?></textarea>
</td>
</tr>

<tr>
<td></td>
<td>
<input
type="submit"
name="update"
value="Update Cabin">
</td>
</tr>

</table>

</form>

<?php } ?>

</body>
</html>
