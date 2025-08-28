<?php
session_start();

if (isset($_SESSION["user_id"]) != null){
    if ($_SESSION['role'] == "Administrator") {
        echo '<div class="confirm-message">Confirm delete user account?</div>'; ?>
        <form action="#" method="post">
            <input type="submit" value="Delete user" name="btnDelete">
            <input type="submit" value="Cancel" name="btnCancel">
        </form>

        <?php
        if(isset($_POST["btnDelete"])){
            include "db_conn.php";
            $user_id = $_GET['id'];
            $DLTquery = "DELETE FROM `users` WHERE `user_id`='$user_id'";
            if (mysqli_query($connection, $DLTquery)){
                echo '<div class="redirecting">User profile successfully deleted! Redirecting...<div>';
                // header(refreshing page in how many sec, the URL/redirect to?)
                header('Refresh: 3; URL=admin_manage_acc.php');
            }else{
                echo "User account deletion failed.";
            }
            mysqli_close($connection);
        }
        else if (isset($_POST["btnCancel"])){
            header("Location: admin_manage_acc.php");
        }
    }
    else {
        header('Location: admin_index.php');
    }
}
else {
    header('Location: admin_index.php');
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
            margin-top: 250px;
        }

        form {
            margin-top: 30px;
        }

        form input[type=submit] {
            border: 2px solid;
            border-radius: 3px;
            background-color: lightgray;
            font-weight: bold;
            font-size: 20px;
            width: 300px;
            height: 50px;
        }

        form input[type=submit]:hover {
            background-color: gray;
        }

        .confirm-message {
            font-size: 40px;
            font-weight: bold;
        }

        .redirecting {
            font-size: 30px;
        }
    </style>
</head>
<body>
    
</body>
</html>