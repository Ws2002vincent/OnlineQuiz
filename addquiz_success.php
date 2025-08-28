<?php
session_start();

if (isset($_SESSION["user_id"]) != null && ($_SESSION['role'] == "Administrator" || $_SESSION['role'] == "educator")){
    echo "Quiz successfully created!<br>";
    include "db_conn.php";
    ?><br><button onclick="window.location.href='view_quiz.php?id=<?php echo  $_SESSION['last_quizID']; ?>'">OK</button><?php
}
else {
    header("Location: index.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create successful!!</title>
    <style>
        body {
            background-color: moccasin;
            text-align: center;
            margin-top: 250px;
            font-size: 40px;
            font-weight: bold;
        }

        button {
            background-color: lightgray;
            width: 250px;
            font-size: 40px;
            height: auto;
            border: 1px solid;
            border-radius: 3px;
        }

        button:hover {
            background-color: gray;
        }
    </style>
</head>
<body>
    
</body>
</html>