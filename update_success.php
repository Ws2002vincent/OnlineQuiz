<?php
session_start();
if (empty($_SESSION['edit_question'])){
    $_SESSION['edit_question'] = 0;
}

if (isset($_SESSION["user_id"]) != null) {
    if ($_SESSION['edit_question'] === 1){
        $_SESSION['edit_question'] = 0;
        echo "<div id='success'>Question details successfully updated!<br></div>";
        ?><br><button onclick="window.location.href='view_quiz.php?id=<?php echo  $_SESSION['quiz_id']; ?>'">OK</button><?php
    }
    else if ($_SESSION['add_question'] === 1){
        $_SESSION['add_question'] = 0;
        echo "<div id='added'>Question successfully created!<br></div>";
        ?><br><button onclick="window.location.href='view_quiz.php?id=<?php echo  $_SESSION['quiz_id']; ?>'">OK</button><?php
    }
    else {
        echo "User information successfully updated! Refreshing...";
        if ($_SESSION["role"] == "Administrator"){
            header('Refresh: 3; URL=admin_manage_acc.php');
        }
        else {
            header('Refresh: 3; URL=edit_user.php');
        }
    }
}
else {
    header("Location: 'index.php'");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Added Successful!!</title>
    <style>
        body {
            background-color: moccasin;
            text-align: center;
            margin-top: 200px;
        }

        #success {
            font-size: 30px;
        }

        button {
            background-color: lightgray;
            border: 1px solid;
            border-radius: 3px;
            width: 150px;
            height: 40px;
            font-weight: bold;
            font-size: 20px;
        }
        
        button:hover {
            background-color: gray;
        }

        #added {
            font-size: 30px;
        }
    </style>
</head>
<body>
    
</body>
</html>