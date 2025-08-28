<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting..</title>
    <style>
        body {
            background-color: gray;
            justify-content: center;
            align-items: center;
            display: flex;
            height: 80vh;
            margin: 0;
        }

        #main {
            height: 50px;
            width: 270px;
            border: 2px solid black;
            overflow: hidden;
            position: relative;
            display: inline-block;
        }

        .dot{
            height: 50px;
            width: 60px;
            background-color: black;
            animation: slide 1s linear infinite;
            display: inline-block;
        }

        #redirectdiv {
            display: inline-block;
        }

        @keyframes slide {
            from {
                transform: translate(0px);
            }
            to {
                transform: translate(270px);
            }
        }
    </style>
</head>
<body>
    <div id="redirectdiv">
        <div id="h1div">
            <h1 style="font-size: 50px;">Redirecting..</h1>
        </div>

        <div id="main">
            <span class="dot"></span>
        </div>
    </div>

    <script>
        setTimeout(function () { <?php
        if ($_SESSION['role'] != "Administrator"){
            ?>window.location.href = "login.php"; <?php
        } else {
            ?>window.location.href = "admin_manage_acc.php"; <?php
        } ?> }, 3000);
    </script>
</body>
</html>