<?php
$conn = new mysqli("localhost", "root", "", "sunnyspot");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM cabin");
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SunnySpot Accommodation</title>

    <link href="https://fonts.googleapis.com/css?family=Quando&display=swap" rel="stylesheet">
    <link href="style.css" rel="stylesheet" type="text/css">
</head>

<body>

<header>
    <img src="images/accommodation.png" alt="Accommodation">
    <h1>SunnySpot Accommodation</h1>
</header>

<section>

<?php
while($row = $result->fetch_assoc())
{
?>

<article>

    <h2><?php echo $row['cabinType']; ?></h2>

    <img src="images/<?php echo $row['photo']; ?>"
         alt="<?php echo $row['cabinType']; ?>">

    <p>
        <span>Details:</span>
        <?php echo $row['cabinDescription']; ?>
    </p>

    <p>
        <span>Price per night:</span>
        $<?php echo $row['pricePerNight']; ?>
    </p>

    <p>
        <span>Price per week:</span>
        $<?php echo $row['pricePerWeek']; ?>
    </p>

</article>

<br><br>

<?php
}
?>

</section>

<footer>
    <p>
        <a href="admin.login.php">Admin Login</a>
    </p>
</footer>

</body>
</html>