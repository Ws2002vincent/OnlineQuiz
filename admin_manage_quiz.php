<?php
session_start();
$_SESSION['view_quiz'] = 0;

if ((isset($_SESSION["user_id"]) != null) && ($_SESSION["role"] === "Administrator")) { ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Quiz</title>
        <style>
            body {
                margin: 0;
                display: flex;
                height: 100vh;
                background-color: moccasin;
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
                width: 132px;
                margin-left: 4px;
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
                position: relative;
                padding-left: 20%;
                font-size: 16px;
            }

            .quiz_container{
                text-align: justify;
                border: 1px solid black;
                padding: 10px;
                margin-bottom: 20px; 
                width: 70%;
                height: 90px;
                background-color: white;
                border: 2px solid;
                border-radius: 3px;
            }

            form input[type=submit] {
                background-color: lightgray;
                border: 1px solid;
                border-radius: 3px;
            }

            form input[type=submit]:hover {
                background-color: gray;
            }

            .buttons {
                text-align: right;
            }

            button {
                background-color: lightgray;
                border: 1px solid;
                border-radius: 3px;
            }

            button:hover {
                background-color: gray;
            }

            #not {
                font-weight: bold;
                font-size: 20px;
            }
        </style>
    </head>
    <body>
    <div id="vertical_line"></div>

    <div id="menu_buttons">
        <form action="#" method="get">
        <h3>Quiz Type</h3>
        <input type="submit" value="Standard" name="btnStandard"><br><br>
        <input type="submit" value="Others" name="btnOthers"><br><br><hr><br></form>
        <button onclick="window.location.href='admin_index.php'">Return to Home</button>
    </div>

    <div id="content">
        <?php $quiz_type = "";
        if ($_SERVER['REQUEST_METHOD'] == "GET"){
        ?> <form action="#" method="get">Quiz Level:  
            <select name="filterYear">
                <option value="none">None</option>
                <option value="year 1">Year 1</option>
                <option value="year 2">Year 2</option>
                <option value="year 3">Year 3</option>
                <option value="year 4">Year 4</option>
                <option value="year 5">Year 5</option>
                <option value="year 6">Year 6</option>
            </select> <?php echo "  "; ?>
            <input type="submit" value="Filter" name="btnFilter"><br><br></form> <?php
            if(isset($_GET['btnStandard'])){
                $_SESSION['quiz_type'] = "standard";
                //Standard Years
            } else if (isset($_GET['btnOthers'])){
                $_SESSION['quiz_type'] = "others";
                //Public Years
            }
            $quiz_type = isset($_SESSION['quiz_type']) ? $_SESSION['quiz_type'] : "";
            if (isset($_GET['btnFilter'])) {
                $quiz_year = $_GET["filterYear"];
                $filter_query = "SELECT * FROM `quiz` WHERE `quiz_type` = '$quiz_type' AND `quiz_level`='$quiz_year'";
                include "db_conn.php";
                $filter_results = mysqli_query($connection, $filter_query);
                if (mysqli_num_rows($filter_results) > 0){
                    while ($row = mysqli_fetch_assoc($filter_results)) {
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
                            if ($quiz_type == "others" && $row['quiz_creator'] != null){
                                $query_creator = "SELECT users.fullname FROM `users` JOIN `quiz` ON users.user_id = quiz.quiz_creator WHERE quiz.quiz_id = '$quiz_id'";
                                $creator_result = mysqli_query($connection, $query_creator);
                                $creator = mysqli_fetch_assoc($creator_result);
                                echo "<br>Created By: " . $creator['fullname'] . "<br>";
                            } else {echo "<br><br>";} ?>
                            <div class="buttons">
                                <button onclick="window.location.href='view_quiz.php?id=<?php echo $row['quiz_id']; ?>'">View Quiz</button>
                                <button onclick="window.location.href='dlt_quiz.php?id=<?php echo $row['quiz_id']; ?>'">Delete Quiz</button>
                            </div>
                        </div><?php
                    }
                    mysqli_close($connection);
                }else {
                    echo "<div id='not'>(No quizzes available yet)</div>";
                }
            }
            else {                
                include "db_conn.php";
                $quiz_query = "SELECT * FROM `quiz` WHERE `quiz_type`='$quiz_type'";
                $quiz_results = mysqli_query($connection, $quiz_query);
                if (mysqli_num_rows($quiz_results) > 0){
                    while ($row = mysqli_fetch_assoc($quiz_results)) {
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
                            if ($quiz_type == "others"){
                                if ($row['quiz_creator'] != null) {
                                    $query_creator = "SELECT users.fullname FROM `users` JOIN `quiz` ON users.user_id = quiz.quiz_creator WHERE quiz.quiz_id = '$quiz_id'";
                                    $creator_result = mysqli_query($connection, $query_creator);
                                    $creator = mysqli_fetch_assoc($creator_result);
                                    $creator_name = $creator['fullname'];
                                    echo "<br>Created By: " . $creator_name . "<br>";
                                }
                            } else {echo "<br><br>";} ?>
                            <div class="buttons">
                                <button onclick="window.location.href='view_quiz.php?id=<?php echo $row['quiz_id']; ?>'">View Quiz</button>
                                <button onclick="window.location.href='dlt_quiz.php?id=<?php echo $row['quiz_id']; ?>'">Delete Quiz</button>
                            </div>
                        </div><?php
                    }
                    mysqli_close($connection);
                }else {
                    echo "<div id='not'>(No quizzes available yet)</div>";
                }
            }
        } ?>
    </div>
    <div id="addQuiz_button">
        <button onclick="window.location.href='add_quiz.php'" style="width: 100px; height: 40px; font-size: 17px;">Add Quiz</button>
    </div>
    </body>
    </html>
<?php } else {
    header("Location: admin_index.php");
}