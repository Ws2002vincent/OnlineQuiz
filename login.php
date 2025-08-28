<?php
session_start();
?>

<!-- Form for user input-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login to EduQuiz</title>
    <style>
        header {
            background-color: black;
            width: 100%;
            display: flex;
            padding: 10px;
        }

        #logo {
            display: inline-block;
            padding: 10px;
        }

        #logopic {
            width: 200px;
            height: auto;
        }

        body {
            background-image: radial-gradient(circle, #e3d4d4, #c4b4b5, #a69597, #88777a, #6c5a5e, #5d4d54, #4d414a, #3d3540, #34353f, #2d343b, #293236, #293030);      
            text-align: center;
            font-family: Arial, sans-serif;
            font-weight: bold;
            margin: 0;
            padding 0;
            overflow: hidden;
        }

        form {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            width: 300px;
            margin: 20px auto;
            text-align: left;
            height: auto;
        }

        #fail_msg {
            color: red;
            text-align: center;
        }

        a:link,
        a:visited {
            color: blue;
        }

        a:hover{
            color: white;
        }

        #btncontainer {
            text-align: center;
        }

        input[type=text],
        input[type=password] {
            width: 70%;
            border: none;
            border-bottom: 2px solid lightgray;
        }

        #btnlogin {
            border-radius: 20px;
            background-color: #615FD6;
            padding: 10px 20px;
            font-family: Impact, fantasy;
            font-size: 100%;
            width: 100px;
            letter-spacing: 1px;
        }

        #btnlogin:hover {
            box-shadow: 0px 0px 10px #615FD6;
            width: 130px;
        }

        #btnreturn {
            border-radius: 20px;
            background-color: #DD4747;
            padding: 10px 20px;
            font-family: Impact, fantasy; 
            font-size: 100%;
            width: 100px;
            letter-spacing: 1px;
        }
        
        #btnreturn:hover {
            box-shadow: 0px 0px 10px #DD4747;
            width: 130px;
        }
    </style>

    <script>
        //view and hide password
        function viewPassword() {
            var user_password = document.getElementById("txtPassword");
            var view_button = document.getElementById("viewButton");

            if (user_password.type === "password") {
                user_password.type = "text";
                view_button.textContent = "Hide";
            } else {
                user_password.type = "password";
                view_button.textContent = "Show";
            }
        }

        //hide login failed message after 3 seconds
        setTimeout(function() { document.getElementById("fail_msg").style.display = "none"; }, 3000);
    </script>
</head>

<div id='test'>
<header>
    <!-- To compare input to database and generate output -->
    <?php
    //establish database connection
    $fail_msg = "";
    include "db_conn.php";

    if (isset($_POST["btnLogin"])){
        $login_user = mysqli_real_escape_string($connection, $_POST["txtUser"]);
        $password = mysqli_real_escape_string($connection, $_POST["txtPassword"]);

        //error message when a field is empty
        if ((empty($login_user)) || (empty($password))) {
            ?>
                <div id="fail_msg">
                    <?php
                        $fail_msg = "⚠ Please fill in all required fields.";
                    ?>
                </div>

                <?php
        }
        else {
            //admin account
            if (($login_user == "admin0633@eduquiz.com" || $login_user == "*admin*") && $password == "admin0633"){
                $_SESSION["user_id"] = "admin";
                $_SESSION["role"] = "Administrator";
                echo "Welcome, admin.";
                header("Location: admin_index.php");
                exit();
            }
            else {
                //user account
                $query = "SELECT * FROM `users` WHERE (`email`='$login_user' OR `username`='$login_user') AND `password`='$password'";
                $result = mysqli_query($connection, $query);
                if (mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_assoc($result);
                    $_SESSION["fullname"] = $row["fullname"];
                    $_SESSION["user_id"] = $row["user_id"];
                    $_SESSION["role"] = $row["user_role"];

                    // redirect to homepage, set homepage name to index.php
                    header("Location: index.php");
                    
                    //close connection to database
                    mysqli_close($connection); 
                }
                else {
                    //error message when login failed
                    ?>
                    <div id="fail_msg">
                        <?php
                            $fail_msg = "⚠ Login failed. Please try again.";
                        ?>
                    </div>
                    <?php
                }
            }
        }
    }
    //return to index.php
    else if (isset($_POST["btnReturn"])){
        header("Location: guestpage.html");  //index.php
    }
    ?>
    <div id="logo">
        <img id="logopic" src="cold, smooth & tasty..png" alt="logo.jpg">
    </div> 
</header>

<body>
    <h2 style="font-size: 40px;">Log in to EduQuiz</h2>

    <!-- Form for user login input -->
    <form action="#" method="post">
        Username or Email: <br><input type="text" name="txtUser" placeholder="Username Or Email"><br><br>
        Password: <br><input type="password" name="txtPassword" id="txtPassword" placeholder="Password">
        <button type="button" onclick="viewPassword()" id="viewButton">Show</button><br><br>
        <span id="fail_msg"><?php echo $fail_msg; ?></span><br><br>

        <div id="btncontainer">
            <input type="submit" value="Login" name="btnLogin" id="btnlogin"><br><br>
            <!-- <input type="submit" value="Return" name="btnReturn" id="btnreturn"> -->
            <button type="button" onclick="redirectToGuestPage()" id="btnreturn">Return</button>
        </div>    
    </form>

    <p>
        Don't have an account? Click <a href="signup.php">here</a> to register.
    </p>

    <script>
        function redirectToGuestPage() {
            window.location.href = "guestpage.html";
        }
    </script>
</body>
    </div>
</html>

