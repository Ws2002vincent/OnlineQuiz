<?php
session_start();
$quiz_id = $_GET['id'];

if (isset($_SESSION['user_id']) && ($_SESSION['role'] === "Administrator" || $_SESSION['role'] === "educator")) {
    $errorQuestion = "";
    $errorOptionA = "";
    $errorOptionB = "";
    $errorOptionC = "";
    $errorOptionD = "";
    $errorAnswer = "";
    $noError = true;

    if (isset($_POST['btnAdd'])){
        include "db_conn.php";
        $question = mysqli_real_escape_string($connection, $_POST['txtQuestion']);
        $optionA = mysqli_real_escape_string($connection, $_POST['txtOptionA']);
        $optionB = mysqli_real_escape_string($connection, $_POST['txtOptionB']);
        $optionC = mysqli_real_escape_string($connection, $_POST['txtOptionC']);
        $optionD = mysqli_real_escape_string($connection, $_POST['txtOptionD']);
        $answer = mysqli_real_escape_string($connection, $_POST['txtAnswer']);

        if (empty($question)) {
            $errorQuestion = "⚠ Question is required";
            $noError = false;
        }
        
        if (empty($optionA)) {
            $errorOptionA = "⚠ Option A is required";
            $noError = false;
        }

        if (empty($optionB)) {
            $errorOptionB = "⚠ Option B is required";
            $noError = false;
        }

        if (empty($optionC)) {
            $errorOptionC = "⚠ Option C is required";
            $noError = false;
        }

        if (empty($optionD)) {
            $errorOptionD = "⚠ Option D is required";
            $noError = false;
        }

        if (empty($answer)) {
            $errorAnswer = "⚠ Answer is required";
            $noError = false;
        }

        if ($answer != $optionA && $answer != $optionB && $answer != $optionC && $answer != $optionD) {
            $errorAnswer = "⚠ Answer should be the same with any one option";
            $noError = false;
        }

        if ($noError === true) {
            $_SESSION['add_question'] = 1;
            $question = ucfirst(trim($question));
            $optionA = ucfirst(trim($optionA));
            $optionB = ucfirst(trim($optionB));
            $optionC = ucfirst(trim($optionC));
            $optionD = ucfirst(trim($optionD));
            $answer = ucfirst(trim($answer));
            $query = "INSERT INTO `questions` (`question`, `optionA`, `optionB`, `optionC`, `optionD`, `answer`, `quiz_id`)
            VALUES ('$question','$optionA','$optionB','$optionC','$optionD','$answer', '$quiz_id')";
            if(mysqli_query($connection, $query)){
                header("Location: update_success.php");
            }
            else {
                $errorUpdate ="Question creation failed, please try again.";
            }
        }
        mysqli_close($connection);
    } ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Add Question</title>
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
                width: 200px;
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
                margin-top: 10px;
                border: 1px solid;
                border-radius: 3px;
                background-color: lightgray;
                width: 150px;
                height: 40px;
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
        <h2>Add New Question</h2>
        <form action="#" method="post">
            Question: <input type="text" name="txtQuestion" placeholder="Enter question">
            <br><span class="error_msg"> <?php echo $errorQuestion; ?></span><br><br>

            Option A: <input type="text" name="txtOptionA" placeholder="Enter first option"><br>
            <span class="error_msg"> <?php echo $errorOptionA; ?></span><br>

            Option B: <input type="text" name="txtOptionB" placeholder="Enter second option"><br>
            <span class="error_msg"> <?php echo $errorOptionB; ?></span><br>

            Option C: <input type="text" name="txtOptionC" placeholder="Enter third option"><br>
            <span class="error_msg"> <?php echo $errorOptionC; ?></span><br>

            Option D: <input type="text" name="txtOptionD" placeholder="Enter fourth option"><br>
            <span class="error_msg"> <?php echo $errorOptionD; ?></span><br><br>
            
            Correct answer: <input type="text" name="txtAnswer" placeholder="Enter answer"><br>
            <span class="error_msg"> <?php echo $errorAnswer; ?></span><br>

            <div id='add'>
                <br><input type="submit" value="Add This Question" name="btnAdd"><br></form>
            </div>
            <br><button onclick="window.location.href='view_quiz.php?id=<?php echo $quiz_id; ?>'">Return</button>
    </body>
    </html>
<?php }
else{
    header("Location: index.php");
} ?>