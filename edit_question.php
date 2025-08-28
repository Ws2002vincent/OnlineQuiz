<?php
session_start();
$question_id = $_GET['id'];
$_SESSION['edit_question'] = 1;

if ((isset($_SESSION["user_id"]) != null) && (($_SESSION["role"] === "Administrator") || ($_SESSION["role"] === "educator"))){
    //admin edit question
    $errorQuestion = "";
    $errorOptionA = "";
    $errorOptionB = "";
    $errorOptionC = "";
    $errorOptionD = "";
    $errorAnswer = "";
    $errorUpdate = "";
    $noError = true;

    if (isset($_POST['btnUpdate'])){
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
        else if (empty($optionA)) {
            $errorOptionA = "⚠ Option A is required";
            $noError = false;
        }
        else if (empty($optionB)) {
            $errorOptionB = "⚠ Option B is required";
            $noError = false;
        }
        else if (empty($optionC)) {
            $errorOptionC = "⚠ Option C is required";
            $noError = false;
        }
        else if (empty($optionD)) {
            $errorOptionD = "⚠ Option D is required";
            $noError = false;
        }
        else if (empty($answer)) {
            $errorAnswer = "⚠ Answer is required";
            $noError = false;
        }
        else if ($answer != $optionA && $answer != $optionB && $answer != $optionC && $answer != $optionD) {
            $errorAnswer = "⚠ Answer should be the same with any one option";
            $noError = false;
        }

        if ($noError === true) {
            $question = ucfirst(trim($question));
            $optionA = ucfirst(trim($optionA));
            $optionB = ucfirst(trim($optionB));
            $optionC = ucfirst(trim($optionC));
            $optionD = ucfirst(trim($optionD));
            $answer = ucfirst(trim($answer));
            $query = "UPDATE `questions` SET `question`='$question',`optionA`='$optionA',`optionB`='$optionB',`optionC`='$optionC',`optionD`='$optionD', `answer`='$answer' WHERE `question_id`='$question_id'";
            if(mysqli_query($connection, $query)){
                header("Location: update_success.php");
            }
            else {
                $errorUpdate ="Question details update failed, please try again.";
            }
        }
        mysqli_close($connection);
    } ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Question</title>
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

            .error_msg{
                color: red;
                margin: 10px;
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

            #update {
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
        </style>
        <script>
            setTimeout(function() {
                var errorMsg = document.getElementsByClassName("error_msg");
                for (var i = 0; i < errorMsg.length; i++) {
                    errorMsg[i].style.display = "none"; }}, 7000);
        </script>
    </head>
    <body>
        <h2>Edit Question</h2>
        <?php
        include 'db_conn.php';
        $query = "SELECT * FROM `questions` WHERE `question_id`='$question_id'";
        $results = mysqli_query($connection, $query);
        if (mysqli_num_rows($results) == 1) {
            $row = mysqli_fetch_assoc($results); 
            $_SESSION['quiz_id'] = $row['quiz_id']; ?>
            <form action="#" method="post">
                Question: <input type="text" name="txtQuestion" value="<?php echo $row['question'];?>">
                <span class="error_msg"> <?php echo $errorQuestion; ?></span><br><br>

                Option A: <input type="text" name="txtOptionA" value="<?php echo $row['optionA'];?>">
                <span class="error_msg"> <?php echo $errorOptionA; ?></span><br>

                Option B: <input type="text" name="txtOptionB" value="<?php echo $row['optionB'];?>">
                <span class="error_msg"> <?php echo $errorOptionB; ?></span><br>

                Option C: <input type="text" name="txtOptionC" value="<?php echo $row['optionC'];?>">
                <span class="error_msg"> <?php echo $errorOptionC; ?></span><br>

                Option D: <input type="text" name="txtOptionD" value="<?php echo $row['optionD'];?>">
                <span class="error_msg"> <?php echo $errorOptionD; ?></span><br><br>
                
                Correct answer: <input type="text" name="txtAnswer" value="<?php echo $row['answer'];?>">
                <span class="error_msg"> <?php echo $errorAnswer; ?></span><br>

                <div id='update'>
                    <br><input type="submit" value="Update Question" name="btnUpdate">
                    <br><span class="error_msg"> <?php echo $errorUpdate; ?></span>
                </div>
            </form>
                <br><button onclick="window.location.href='view_quiz.php?id=<?php echo $row['quiz_id']; ?>'">Return</button><?php
            mysqli_close($connection);
        } ?>
    </body>
    </html>
<?php }
else {
    header("Location: 'index.php'");
}
?>