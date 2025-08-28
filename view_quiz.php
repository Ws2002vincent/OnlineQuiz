<?php
session_start();
$_SESSION['view_quiz'] = 1;
$_SESSION['edit_question'] = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Quiz</title>
    <style>
        body {
            background-color: moccasin;
        }

        .question_container {
            width: 80%;
            margin: 20px auto;
            background-color: white;
            border: 2px solid black;
            border-radius: 4px;
            padding: 10px;
        }

        .question_info{
            text-align: justify;
            padding: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid;
        }

        .buttons {
            text-align: right;
        }

        #addQuiz_button{
            position: fixed;
            bottom: 0;
            right: 0;
            margin-right: 20px;
            margin-bottom: 20px;
        }

        button {
            background-color: lightgray;
            border: 1px solid;
            border-radius: 3px;
            height: 20px;
        }

        button:hover {
            background-color: gray;
        }
    </style>
</head>
<body>
    <?php
    $quiz_id = $_GET['id'];
    $_SESSION['quiz_id'] = $quiz_id;
    include "db_conn.php";
    $quiz_query = "SELECT `quiz_title` FROM `quiz` WHERE `quiz_id` = '$quiz_id'";
    $quiz_results = mysqli_query($connection, $quiz_query);
    $quiz_row = mysqli_fetch_assoc($quiz_results);
    $question_query = "SELECT * FROM `questions` WHERE `quiz_id` = '$quiz_id'";
    $question_results = mysqli_query($connection, $question_query);

    if ((isset($_SESSION["user_id"]) != null) && ($_SESSION["role"] === "Administrator" || $_SESSION["role"] === "educator")) {
        //Admin view quiz
        if ($_SESSION['role'] == "Administrator") {
            ?><button onclick="window.location.href='admin_manage_quiz.php'">Return</button><?php
        } 
        else if ($_SESSION['role'] == "educator") {
            ?><button onclick="window.location.href='all_quiz.php?id=<?php echo $_SESSION['quiz_type']; ?>'">Return</button><?php
        } ?>
        <div class="question_container"><?php
        echo "<h2>Quiz Title: " . $quiz_row['quiz_title'] . "</h2>";
        $index = 0;
        if (mysqli_num_rows($question_results) > 0) {
            while ($row = mysqli_fetch_assoc($question_results)) {
                ?><div class="question_info"><?php
                $index += 1;
                echo "Question #" . $index . "<br><hr>";
                // echo "Question ID: " . $row["question_id"] . "<br>";
                echo "Question: " . $row["question"]. "<br><br>";
                echo "Option A: " . $row["optionA"]. "<br>";
                echo "Option B: " . $row["optionB"]. "<br>";
                echo "Option C: " . $row["optionC"]. "<br>";
                echo "Option D: " . $row["optionD"]. "<br><br>";
                if ($row["answer"] == $row["optionA"]){
                    $answer = "A. ";
                }
                else if ($row["answer"] == $row["optionB"]){
                    $answer = "B. ";
                }
                if ($row["answer"] == $row["optionC"]){
                    $answer = "C. ";
                }
                if ($row["answer"] == $row["optionD"]){
                    $answer = "D. ";
                }
                echo "Correct Answer: " . $answer . $row["answer"]. "<br><br>";
                ?><div class="buttons"><?php
                    if (($_SESSION['role'] == "Administrator") || ($_SESSION['role'] == "educator" && $_SESSION['quiz_type'] == "MyQuiz")) {
                        ?><button onclick="window.location.href='edit_question.php?id=<?php echo $row['question_id']; ?>'">Edit Question</button>
                        <button onclick="window.location.href='dlt_question.php?id=<?php echo $row['question_id']; ?>'">Remove Question</button>
                    <?php } ?>
                </div>
            </div>
            <?php } mysqli_close($connection); ?>
        </div> <?php
        } ?>
        <div id="addQuiz_button"><?php
        if (($_SESSION['role'] == "Administrator") || ($_SESSION['role'] == "educator" && $_SESSION['quiz_type'] == "MyQuiz")) {
            ?><button onclick="window.location.href='add_question.php?id=<?php echo $quiz_id; ?>'">Add Question</button>
            <br><br><button onclick="window.location.href='dlt_quiz.php?id=<?php echo $quiz_id; ?>'">Delete Quiz</button>
        <?php } ?></div><?php
    }
    else {
        header("Location: index.php");
    }

    ?>
</body>
</html>