<?php
session_start();

if ((isset($_SESSION["user_id"]) != null) && ($_SESSION["role"] === "student" || $_SESSION["role"] === "Administrator")){
    ?><!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>View My Results</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@300&family=Open+Sans:wght@300;500&display=swap" rel="stylesheet">
        <style>
            body{
                background-color: moccasin;
                text-align: center;
            }

            .infoContainer {
                width: 80%;
                margin: 20px auto;
                background-color: white;
                border: 2px solid black;
                border-radius: 3px;
                padding: 10px;
            }

            .resultInfo{
                text-align: justify;
                border: 1px solid black;
                padding: 10px;
                margin-bottom: 20px;
                border-radius: 3px;
                background-color: lightyellow;
                font-size: 18px;
                font-family: 'Noto Sans', sans-serif;
                font-family: 'Open Sans', sans-serif;
            }

            #no {
                font-size: 30px;
                font-weight: bold;
            }

            button {
                background-color: lightgray;
                width: 130px;
                height: 40px;
                font-weight: bold;
                font-size: 20px;
                border: 1px solid;
                border-radius: 3px;
            }

            button:hover {
                background-color: gray;
            }
        </style>
    </head>
    <body>
        <?php if ($_SESSION['role'] == "Administrator") {
            $user_id = $_GET['id'];
            ?><button onclick="window.location.href='admin_manage_acc.php'">Return</button><?php
        } else {
            $user_id = $_SESSION['user_id'];
            ?><button onclick="window.location.href='index.php'">Return</button><?php
        }
        $query = "SELECT * FROM `results` WHERE `student_id` = '$user_id'";
        include "db_conn.php";
        $results = mysqli_query($connection, $query);
            if (mysqli_num_rows($results) > 0){
                ?>
                <div class="infoContainer">
                <h2>View Results</h2>
                    <?php
                    while ($row = mysqli_fetch_assoc($results)) {
                        ?>
                        <div class="resultInfo">
                            <?php
                            echo "Quiz Title: " . $row["quiz_title"] . "<br>";
                            echo "Score: " . $row["score"]. "<br>";
                            echo "Completion Date & Time: " . $row["datetime"]. "<br>";
                            ?>
                        </div><?php 
                    } mysqli_close($connection); ?>
                </div><?php
            }
            else {
                echo "<div id='no'><br>No results available yet.</div>";
            }
    ?></body>
    </html><?php
} else {
    header('Location: index.php');
}
?>