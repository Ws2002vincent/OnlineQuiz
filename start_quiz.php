<?php
session_start();
$quiz_id = $_GET['id'];
$_SESSION['quiz_id'] = $_GET['id'];

if ($_SESSION['user_id'] != null) {
  ?><!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Quiz</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;500&display=swap" rel="stylesheet">
    <style>
      body {
        background-color: moccasin;
      }

      .quiz-container {
        width: 80%;
        margin: 20px auto;
        background-color: white;
        border: 2px solid black;
        border-radius: 3px;
        padding: 10px;
      }

      .question {
        text-align: justify;
        border: 2px solid #ccc;
        padding: 10px;
        margin-bottom: 20px;
        font-size: 18px;
        font-family: 'Open Sans', sans-serif;
      }

      form input[type=submit] {
        font-weight: bold;
        background-color: lightgray;
        border: 1px solid;
        border-radius: 3px;
        height: 30px;
        font-size: 17px;
      }

      form input[type=submit]:hover {
        background-color: gray;
      }
    </style>
  </head>
  <body>
    <div class="quiz-container">
      <form method="post" action="submit_quiz.php">
        <?php
      include 'db_conn.php';
        $query = "SELECT * FROM `questions`WHERE `quiz_id` = $quiz_id";
        $result = mysqli_query($connection, $query);
        $title_query = "SELECT `quiz_title` FROM `quiz` WHERE `quiz_id` = $quiz_id";
        $title_result = mysqli_query($connection, $title_query);
        $title = mysqli_fetch_assoc($title_result);
        $index = 0;
        echo "<h1>" . $title['quiz_title'] . "</h1>";
        while ($row = mysqli_fetch_assoc($result)) {
          ?>
          <div class="question"><?php
            $index += 1;
            echo "Question #" . $index . " <hr>"; ?>
            <p><?php echo $row["question"]; ?></p>
            <input type="hidden" name="question_ids[]" value="<?php echo $row['question_id']; ?>">
            <input type="radio" name="answers[<?php echo $row['question_id']; ?>]" value="<?php echo htmlspecialchars($row['optionA']); ?>"> <?php echo $row["optionA"]; ?><br>
            <input type="radio" name="answers[<?php echo $row['question_id']; ?>]" value="<?php echo htmlspecialchars($row['optionB']); ?>" > <?php echo $row['optionB']; ?><br>
            <input type="radio" name="answers[<?php echo $row['question_id']; ?>]" value="<?php echo htmlspecialchars($row['optionC']); ?>" > <?php echo $row["optionC"]; ?><br>
            <input type="radio" name="answers[<?php echo $row['question_id']; ?>]" value="<?php echo htmlspecialchars($row['optionD']); ?>" > <?php echo $row["optionD"]; ?><br>
          </div>
          <?php
        }
        mysqli_close($connection);
        ?>
        <input type="submit" value="Submit Quiz">
      </form>
    </div>
  </body>
  </html>
<?php }
else {
  header("Location: index.php");
} ?>
