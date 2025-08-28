<?php
session_start();
$question_id = $_GET['id'];
$quiz_id = $_SESSION['quiz_id'];

if (isset($_SESSION["user_id"]) != null && ($_SESSION['role'] == "Administrator" || $_SESSION['role'] == "educator")){
    echo "<div id='confirm'>Confirm delete question?<br><br><div>";
    if(isset($_POST["btnDelete"])){
        include "db_conn.php";
        $DLTquery = "DELETE FROM `questions` WHERE `question_id`='$question_id'";
        if (mysqli_query($connection, $DLTquery)){
            echo "Question has been successfully deleted!";
        }else{
            echo "Quiz deletion failed.";
        }
        mysqli_close($connection);
    } ?>
    <form action="#" method="post">
        <br><input type="submit" value="Delete Question" name="btnDelete">
        </form><button onclick="window.location.href='view_quiz.php?id=<?php echo $quiz_id; ?>'">Return</button>
    <?php
}
else {
    header('Location: index.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Confirmation</title>
    <style>
        body {
            background-color: moccasin;
            text-align: center;
            margin-top: 200px;
        }

        form input[type=submit],
        button {
            width: 200px;
            height: 50px;
            font-size: 20px;
            font-weight: bold;
            border: 1px solid black;
            border-radius: 3px;
            background-color: lightgray;
        }

        form input[type=submit]:hover {
            background-color: gray;
        }

        button:hover {
            background-color: gray;
        }

        #confirm {
            font-size: 30px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    
</body>
</html>