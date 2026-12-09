<?php

$conn = new mysqli("localhost", "root", "", "sunnyspot");

if ($conn->connect_error)
{
    die("Connection failed: " . $conn->connect_error);
}

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $cabinType = $_POST['cabinType'];
    $description = $_POST['description'];
    $ppn = $_POST['ppn'];
    $ppw = $_POST['ppw'];
    $photo = $_POST['photo'];

    $stmt = $conn->prepare(
        "INSERT INTO cabin
        (cabinType, cabinDescription, pricePerNight, pricePerWeek, photo)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssiis",
        $cabinType,
        $description,
        $ppn,
        $ppw,
        $photo
    );

    if($stmt->execute())
    {
        echo "<p style='color:green;'>
              Cabin added successfully!
              </p>";
    }
    else
    {
        echo "<p style='color:red;'>
              Error adding cabin.
              </p>";
    }
}

?>

<form method="post">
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

<h1>Insert a Cabin</h1>

<p>
<a href="admin.Menu.php">Back to Admin Menu</a>
</p>

<hr>

Cabin Name:
<input type="text" name="cabinType"><br><br>

Price Per Night:
<input type="text" name="ppn"><br><br>

Price Per Week:
<input type="text" name="ppw"><br><br>

Description:
<textarea name="description"></textarea><br><br>

Photo:
<input type="text" name="photo"><br><br>

<input type="submit" value="Add Cabin">

</form>

