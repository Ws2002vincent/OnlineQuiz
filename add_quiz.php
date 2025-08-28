<?php
session_start();

if (isset($_SESSION['user_id']) && ($_SESSION['role'] === "Administrator" || $_SESSION['role'] === "educator")) {
    $errorQuiz = "";
    $errorCreate = "";
    $noError = true;

    if (isset($_POST['btnAdd'])){
        include "db_conn.php";
        $quiz_title = mysqli_real_escape_string($connection, $_POST['txtQuiz']);
        $quiz_type = mysqli_real_escape_string($connection, $_POST['quizType']);
        $quiz_level = mysqli_real_escape_string($connection, $_POST['quizLevel']);

        if (empty($quiz_title)) {
            $errorQuiz = "⚠ Quiz title is required";
            $noError = false;
        }

        if ($noError === true) {
            $quiz_title = ucfirst(trim($quiz_title));
            if ($_SESSION['role'] === "Administrator") {
                $query = "INSERT INTO `quiz` (`quiz_title`, `quiz_type`, `quiz_level`) VALUES ('$quiz_title','$quiz_type','$quiz_level')";
            }
            else if ($_SESSION['role'] === "educator") {
                $creator_id = $_SESSION['user_id'];
                $query = "INSERT INTO `quiz` (`quiz_title`, `quiz_type`, `quiz_level`, `quiz_creator`) VALUES ('$quiz_title','$quiz_type','$quiz_level', '$creator_id')";
            }
            if(mysqli_query($connection, $query)){
                $quiz_id = mysqli_insert_id($connection);
                $_SESSION['last_quizID'] = $quiz_id;
                header("Location: addquiz_success.php");
            }
            else {
                $errorCreate ="Quiz creation failed, please try again.";
            }
        }
        mysqli_close($connection);
    } ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Add Quiz</title>
        <style>
            body {
                display: inline-block;
                margin: 0;
                background-color: moccasin;
                margin: 100px 0 0 600px;
                text-align: center;
            }

            form {
                background-color: white;
                border: 2px solid black;
                border-radius: 4px;
                text-align: left;
                padding: 20px;
            }

            form input[type=submit] {
                border: 1px solid;
                border-radius: 3px;
                background-color: lightgray;
                width: 150px;
                height: 30px;
            }

            form input[type=submit]:hover {
                background-color: gray;
            }

            #add {
                text-align: center;
                margin-top: 10px;
            }

            button {
                margin-top: 20px;
                border: 1px solid;
                border-radius: 3px;
                background-color: lightgray;
                width: 100px;
                height: 30px;
            }

            button:hover {
                background-color: gray;
            }

            .error_msg{
                color: red;
                margin: 10px;
            }
        </style>
        <script>
            setTimeout(function() {
                var errorMsg = document.getElementsByClassName("error_msg");
                for (var i = 0; i < errorMsg.length; i++) {
                    errorMsg[i].style.display = "none"; }}, 4000);
        </script>
    </head>
    <body>
        <h2>Create New Quiz</h2>
        <form action="#" method="post">
            Quiz Title: <input type="text" name="txtQuiz" placeholder="Enter quiz name">
            <span class="error_msg"> <?php echo $errorQuiz; ?></span><br>

            <?php if ($_SESSION['role'] === "Administrator") { ?>
                <br>Quiz Type: <select name="quizType">
                ?><option value="standard">Standard</option>
                <option value="others">Others</option></select><?php
            } else {
                ?><input type="hidden" name="quizType" value="others"><?php
            }?>

            <br><br>Quiz Level: <select name="quizLevel">
                <option value="year 1">Year 1</option>
                <option value="year 2">Year 2</option>
                <option value="year 3">Year 3</option>
                <option value="year 4">Year 4</option>
                <option value="year 5">Year 5</option>
                <option value="year 6">Year 6</option>
            </select><br>

                <div id='add'>
            <br><input type="submit" value="Create Quiz" name="btnAdd"></form>
                </div>
            <?php if ($_SESSION['role'] == "Administrator") {
                ?><button onclick="window.location.href='admin_manage_quiz.php'">Return</button><?php
            } else if ($_SESSION['role'] == "educator") {
                ?><button onclick="window.location.href='all_quiz.php?id=<?php echo $_SESSION['quiz_type']; ?>'">Return</button><?php
            } ?><br><span class="error_msg"> <?php echo $errorCreate; ?></span>
    </body>
    </html>
<?php }
else{
    header("Location: index.php");
} ?>