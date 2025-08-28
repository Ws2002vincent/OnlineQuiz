<?php
session_start();
$quiz_type = isset($_GET['id']) ? $_GET['id'] : null;
$myquiz = 0;

if ($quiz_type !== null) {
    $_SESSION['quiz_type'] = $quiz_type;
    $_SESSION['view_quiz'] = 0;
}

if (isset($_SESSION["user_id"]) != null) { ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Quizzes</title>
        <style>
            body {
                margin: 0;
                display: flex;
                height: 100vh;
                background-color: moccasin;
                background-image: url('quiz_back.png');
                background-size: 100% 100%;
            }

            #vertical_line {
                height: 1000px;
                width: 1px;
                background-color: black;
                margin-left: 140px;
                position: fixed;
            }

            #menu_buttons{
                text-align: center;
                position: fixed;
                width: 140px;
                /* background-color: #9CF6DA; */
                background-image: url('quiz_back.png');
                height: 100%;
                opacity: 1;
            }

            #addQuiz_button{
                position: fixed;
                bottom: 0;
                right: 0;
                margin-right: 20px;
                margin-bottom: 20px;
            }

            #content{
                width: 60%;
                height: 100%;
                margin: 10px 200px;
                position: fixed;
                padding-left: 20%;
            }

            .quiz_container{
                text-align: justify;
                border: 2px solid black;
                padding: 10px;
                margin-bottom: 20px; 
                width: 70%;
                height: 90px;
                border-radius: 5px;
                background-color: white;
            }

            .buttons {
                text-align: right;
            }

            form input[type=submit] {
                background-color: lightgray;
                border: 1px solid;
                border-radius: 3px
            }

            form input[type=submit]:hover {
                background-color: gray;
            }

            button {
                background-color: lightgray;
                border: 1px solid;
                border-radius: 3px
            }

            button:hover {
                background-color: gray;
            }
        </style>
    </head>
    <body>
    <div id="vertical_line"></div>
    <div id="menu_buttons">
    <form action="#" method="post">
    <h3>Quiz Level</h3>
    <input type="submit" value="Year 1" name="btnYear1"><br><br>
    <input type="submit" value="Year 2" name="btnYear2"><br><br>
    <input type="submit" value="Year 3" name="btnYear3"><br><br>
    <input type="submit" value="Year 4" name="btnYear4"><br><br>
    <input type="submit" value="Year 5" name="btnYear5"><br><br>
    <input type="submit" value="Year 6" name="btnYear6"><br><br><hr><br></form>
    <button onclick="window.location.href='index.php'">Return to Home</button>
    </div>
    <div id="content">
        <?php if ($_SERVER['REQUEST_METHOD'] == "POST") {
            if(isset($_POST['btnYear1'])){
                $quiz_year = "year 1";
            }
            else if(isset($_POST['btnYear2'])){
                $quiz_year = "year 2";
            }
            else if(isset($_POST['btnYear3'])){
                $quiz_year = "year 3";
            }
            else if(isset($_POST['btnYear4'])){
                $quiz_year = "year 4";
            }
            else if(isset($_POST['btnYear5'])){
                $quiz_year = "year 5";
            }
            else if(isset($_POST['btnYear6'])){
                $quiz_year = "year 6";
            }

            $creator_id = $_SESSION['user_id'];
            if ($quiz_type == "MyQuiz"){
                $myquiz = 1;
                $quiz_type = "others";
                $query = "SELECT * FROM `quiz` WHERE `quiz_type` = 'others' AND `quiz_level`='$quiz_year' AND `quiz_creator` = '$creator_id'";
            }
            else if ($_SESSION['role'] == "educator" && $quiz_type == "others") {
                $query = "SELECT * FROM `quiz` WHERE `quiz_type` = 'others' AND `quiz_level` = '$quiz_year' AND (`quiz_creator` != '$creator_id' OR `quiz_creator` IS NULL)";
            }
            else {
                $query = "SELECT * FROM `quiz` WHERE `quiz_type` = '$quiz_type' AND `quiz_level`='$quiz_year'";
            }
            include "db_conn.php";
            $results = mysqli_query($connection, $query);
            if (mysqli_num_rows($results) > 0){
                while ($row = mysqli_fetch_assoc($results)) {
                    ?>
                    <div class=quiz_container>
                        <?php
                        $quiz_id = $row['quiz_id'];
                        echo "Quiz Title: " . $row["quiz_title"] . "<br>";
                        echo "Quiz Level: " . ucfirst($row["quiz_level"]) . "<br>";
                        $query_count = "SELECT COUNT(*) AS question_count FROM `questions` WHERE `quiz_id` = '$quiz_id'";
                        $count_result = mysqli_query($connection, $query_count);
                        $count_data = mysqli_fetch_assoc($count_result);
                        $count = $count_data['question_count'];
                        echo "Total Questions: $count Questions";
                        if ($row['quiz_type'] == "others" && $row['quiz_creator'] != null){
                            $query_creator = "SELECT users.fullname FROM `users` JOIN `quiz` ON users.user_id = quiz.quiz_creator WHERE quiz.quiz_id = '$quiz_id'";
                            $creator_result = mysqli_query($connection, $query_creator);
                            $creator = mysqli_fetch_assoc($creator_result);
                            echo "<br>Created By: " . $creator['fullname'] . "<br>";
                        } else {echo "<br><br>";} ?>
                        <div class="buttons"><?php
                        if (($quiz_type == "standard") && ($_SESSION['role'] == "educator")) {
                            ?><button onclick="window.location.href='view_quiz.php?id=<?php echo $row['quiz_id']; ?>'">View Quiz</button><?php
                        }
                        else if (($quiz_type == "others") && ($row['quiz_creator'] == $_SESSION['user_id']) && ($_SESSION['role'] == "educator")) {
                            ?><button onclick="window.location.href='view_quiz.php?id=<?php echo $row['quiz_id']; ?>'">View Quiz</button>
                            <button onclick="window.location.href='dlt_quiz.php?id=<?php echo $row['quiz_id']; ?>'">Delete Quiz</button><?php
                        }
                        else if (($quiz_type == "others") && ($_SESSION['role'] == "educator")) {
                            ?><button onclick="window.location.href='view_quiz.php?id=<?php echo $row['quiz_id']; ?>'">View Quiz</button><?php
                        }
                        else if ($_SESSION['role'] == "student") {
                            if ($count != 0) {
                                ?><button onclick="window.location.href='start_quiz.php?id=<?php echo $row['quiz_id']; ?>'">Attempt Quiz</button><?php
                            } else {
                                echo "(No questions available)";
                            }
                        }
                        ?></div>
                    </div><?php
                }
                mysqli_close($connection); 
            } else {
                echo "(No quizzes available yet)";
            }
        }
        if ($_SESSION['role'] == "educator" && ($myquiz == 1 || $quiz_type == "MyQuiz")) {?>
            <div id="addQuiz_button">
                <button onclick="window.location.href='add_quiz.php'">Add Quiz</button>
            </div><?php }
    ?></body>
    </html>
<?php }
else {
    header("Location: index.php");
}