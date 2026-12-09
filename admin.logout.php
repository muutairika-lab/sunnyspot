<?php
session_start();

$_SESSION = array();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Logged Out</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            text-align:center;
            margin-top:100px;
        }

        .message{
            color:darkgrey;
            font-size:24px;
            margin-bottom:20px;
        }

        .btn{
            background-color:lightgrey;
            color:black;
            padding:10px 20px;
            text-decoration:none;
            border-radius:5px;
        }
    </style>
</head>

<body>

<div class="message">
    Successfully Logged Out
</div>

<p>
    <a class="btn" href="admin.login.php">
        Return to Login
    </a>
</p>

</body>
</html>