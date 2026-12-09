<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "Testadmin" && $password == "apple123") {

        $_SESSION['admin'] = $username;

        header("Location: admin.Menu.php");
        exit();
    } else {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <div style="margin-left:30px">
    <title>SunnySpot Admin Login</title>
</head>
<body>

<h1>SunnySpot Admin Login</h1>

<?php
if ($error != "") {
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="post">

    <p>
        Username:
        <input type="text" name="username">
    </p>

    <p>
        Password:
        <input type="password" name="password">
    </p>

    <p>
        <input type="submit" value="Login">
    </p>

</form>

</body>
</html>