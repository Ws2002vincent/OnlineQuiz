<?php
session_start();
$quiz_id = $_GET['id'];

if (isset($_SESSION["user_id"]) != null && ($_SESSION['role'] == "Administrator" || $_SESSION['role'] == "educator")){
    echo "<div id='confirm'>Confirm delete quiz?</div><br><br>"; ?>
    <form action="#" method="post">
        <input type="submit" value="Delete Quiz" name="btnDelete">
        <?php 
        if ($_SESSION['view_quiz'] == 1) {
            $_SESSION['view_quiz'] = 0; ?>
            </form><button onclick="window.location.href='view_quiz.php?id=<?php echo $quiz_id; ?>'">Return</button><?php
        } else {
            ?><input type="submit" value="Cancel" name="btnCancel"></form><?php
        }

    if(isset($_POST["btnDelete"])){
        include "db_conn.php";
        $DLTquery = "DELETE FROM `quiz` WHERE `quiz_id`='$quiz_id'";
        if (mysqli_query($connection, $DLTquery)){
            echo "<div id='directing'>Quiz has been successfully deleted! Redirecting...</div>";
            // header(refreshing page in how many sec, the URL/redirect to?)
            if ($_SESSION['role'] == "Administrator"){
                header('Refresh: 3; URL=admin_manage_quiz.php');
            } else {
                header('Refresh: 3; URL=all_quiz.php');
            }
        }else{
            echo "<div id='directing'>Quiz deletion failed.</div>";
        }
        mysqli_close($connection);
    }
    else if (isset($_POST["btnCancel"])){
        if ($_SESSION['role'] == "Administrator"){
            header("Location: admin_manage_quiz.php");
        } else {
            header("Location: all_quiz.php?id={$_SESSION['quiz_type']}");
        }
    }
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
            margin-top: 240px;
        }

        form input[type=submit],
        button {
            width: 220px;
            height: 50px;
            font-size: 28px;
            font-weight: bold;
            border: 1px solid black;
            border-radius: 7px;
            background-color: lightgray;
        }

        form input[type=submit]:hover,
        button:hover {
            background-color: gray;
        }

        #confirm {
            font-weight: bold;
            font-size: 40px;
        }

        #directing {
            font-size: 30px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    
</body>
