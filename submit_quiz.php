<?php
session_start();
include 'db_conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['user_id'] != NULL) {
    if (isset($_POST['question_ids'], $_POST['answers'])) {
        ?><button onclick="window.location.href='index.php'">Return</button><br><br><?php
        $user_id = $_SESSION['user_id'];
        $quiz_id = $_SESSION['quiz_id'];
        $question_ids = $_POST['question_ids'];
        $user_answers = $_POST['answers'];
        $question_ids = array_map('intval', $question_ids);
        $query = "SELECT `question_id`, `answer`, `quiz_id` FROM `questions` WHERE `question_id` IN (" . implode(',', $question_ids) . ")";
        $result = mysqli_query($connection, $query);
        ?> <div id='result'>
        <?php if ($result != null) {
            $score = 0;
            $question_index = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $question_id = $row['question_id'];
                $correct_answer = $row['answer'];
                $question_index++;
                echo "Question #" . $question_index . " ";
                if (isset($user_answers[$question_id])) {
                    if ($user_answers[$question_id] == $correct_answer) {
                        $score++;
                    } else {
                        echo "(incorrect)";
                    }
                    echo "<br>Correct Answer: " . $correct_answer . "<br>";
                    echo "User Answer: " . $user_answers[$question_id] . "<br><br>";
                } else {
                    echo "(not answered)<br>Correct Answer: " . $correct_answer . "<br>User Answer: Not Selected <br><br>";
                }
            }
            echo "Your score is: " . $score . "/" . count($question_ids);
            $total = count($question_ids);
        } else {
            echo "Error retrieving questions from the database.";
        }
    } else {
        ?><button onclick="window.location.href='index.php'">Return</button><br><br><?php
        echo "<div id='notanswer'>You have not answered any questions.<br><br>Your Score is 0.</div>";
        $score = 0;
        $user_id = $_SESSION['user_id'];
        $quiz_id = $_SESSION['quiz_id'];
        $query_count = "SELECT COUNT(*) AS question_count FROM `questions` WHERE `quiz_id` = '$quiz_id'";
        $count_result = mysqli_query($connection, $query_count);
        $count_data = mysqli_fetch_assoc($count_result);
        $total = $count_data['question_count'];
    } ?>
    </div> <?php
    //save results to database
    $result_score = $score . " correct out of " . $total;
    $title_query = "SELECT `quiz_title` FROM `quiz` WHERE `quiz_id` = '$quiz_id'";
    $title_result = mysqli_query($connection, $title_query);
    $title_row = mysqli_fetch_assoc($title_result);
    $quiz_title = $title_row['quiz_title'];
    $result_query = "INSERT INTO `results` (`quiz_title`, `score`, `datetime`, `student_id`) VALUES ('$quiz_title', '$result_score', NOW(), '$user_id')";
    if(mysqli_query($connection, $result_query)){
        echo "<br><br><span style='font-weight: bold; font-size: 20px;'>Final results for this attempt have been saved.</span>";
    }
    mysqli_close($connection);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Submitted</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@300&family=Open+Sans:wght@300;500&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: moccasin;
            text-align: center;
            margin-top: 100px;
        }

        button {
            border: 1px solid;
            border-radius: 3px;
            background-color: lightgray;
            font-weight: bold;
            width: 80px;
            height: 30px;
        }

        button:hover {
            background-color: gray;
        }

        #result {
            background-color: white;
            border: 2px solid;
            border-radius: 3px;
            width: 300px;
            height: auto;
            padding: 10px;
            margin-left: 600px;
            font-family: 'Noto Sans', sans-serif;
            font-family: 'Open Sans', sans-serif;
        }

        #notanswer {
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    
</body>
</html>