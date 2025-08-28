<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduQuiz - Home</title>
    <style>
        body {
            height: 100%;
            padding: 0;
            margin: 0;
        }
        
        header {
            background-color: black;
            height: auto;
            width: 100%;
            display: flex;
        }

        #dashboard {
            display: flex;
        }

        #logodiv {
            margin-left: 15px;
        }

        #logo {
            width: 200px;
            padding: 20px;
        }

        #nav {
            color: white;
            font-size: 20px;
            margin: 25px -150px 0 240px;
            padding-left: 10px;
            z-index: 1;
            width: 550px;
        }
        #nav ul {
            text-align: left;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        #nav ul li {
            display: inline-block;
            position: relative;
            padding: 15px 20px;
        }

        #nav ul li:hover {
            background-color: #B4ABC4;
        }

        #nav ul li ul {
            padding: 0;
            position: absolute;
            top: 100%;
            left: 0;
            width: 150px;
            display: none;
            background: #555;
            list-style: none;
        }

        #nav ul li ul li {
            display: block;
            color: #fff;
            padding: 10px;
        }

        #nav ul li ul li:hover {
            background-color: #666;
        }

        #nav ul li:hover > ul {
            display: block;
            visibility: visible;
            opacity: 1;
        }

        #profile {
            margin: -5px 0 0 -80px;
        }

        /* Slideshow container */
        .slideshow-container {
            max-width: 1000px;
            position: relative;
            margin: auto;
            border: 2px solid #ddd; /* Border color */
            border-radius: 8px; /* Optional: Rounded corners for the container */
            overflow: hidden; /* Hide the overflowing content */
        }

        /* Slides */
        .mySlides {
            display: none;
            height: 450px; /* Set a specific height for the slides */
        }

        img {
            width: 100%; /* Make the images fill their container */
            height: auto; /* Maintain the aspect ratio */
        }

        /* Next & previous buttons */
        .prev {
            cursor: pointer;
            position: absolute;
            top: 50%;
            width: auto;
            padding: 16px;
            margin-top: -22px;
            color: white;
            font-weight: bold;
            font-size: 18px;
            transition: 0.6s ease;
            border-radius: 0 3px 3px 0;
            user-select: none;
            left: 0;
        }
        
        .next {
            cursor: pointer;
            position: absolute;
            top: 50%;
            width: auto;
            padding: 16px;
            margin-top: -22px;
            color: white;
            font-weight: bold;
            font-size: 18px;
            transition: 0.6s ease;
            border-radius: 0 3px 3px 0;
            user-select: none;
        }

        /* Position the "next button" to the right */
        .next {
            right: 0;
            border-radius: 3px 0 0 3px;
        }

        /* On hover, add a black background color with a little bit see-through */
        .prev:hover, .next:hover {
            background-color: rgba(0,0,0,0.8);
        }

        /* The dots/bullets/indicators */
        .dot {
            cursor: pointer;
            height: 15px;
            width: 15px;
            margin: 0 2px;
            background-color: #bbb;
            border-radius: 50%;
            display: inline-block;
            transition: background-color 0.6s ease;
        }

        .active, .dot:hover {
            background-color: #717171;
        }

        /* Fading animation */
        .fade {
            animation-name: slideRightToLeft;
            animation-duration: 2s;
        }

        @keyframes slideRightToLeft {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);   
            }
        }

        /* On smaller screens, decrease text size */
        @media only screen and (max-width: 300px) {
            .prev, .next {font-size: 11px}
        }

        #slidingimage {
            text-align: center;
            margin-top: 20px;
            position: relative;
            z-index: 0;
        }

        #imagecontainer {
            background-image: url('background.png');
            background-size: 100% 100%;
            height: 100vh;
        }

        #logout {
            padding: 30px;
        }

        #logoutbtn {
            width: 80px;
            height: 40px;
            background-color: moccasin;
            border-radius: 5px;
            border: 2px solid;    
            font-weight: bold;
            margin-left: 350px;
            margin-top: 5px;
        }

        #logoutbtn:hover {
            background-color: burlywood;
        }

        footer {
            background-color: black;
            clear: both;
            width: 100%;
        }

        #footerpic {
            width: 200px;
            margin: 50px 0 0 660px;
        }

        #copy1 {
            color: white;
            margin: 80px 0 0 50px;
            display: inline-block;
        }

        #copy2 {
            display: inline-block;
            color: white;
            margin: 0 0 0 600px;
        }
    </style>
</head>

<body>
    <?php
    if (isset($_SESSION["user_id"]) != null){
        if ($_SESSION["role"] == "Administrator"){
            //include or redirect to admin page layout.html
            echo "Welcome back, " . $_SESSION['role'] . "<br>";
            ?><ul>Menu:
                <li><a href="admin_manage_acc.php">Manage User Accounts</a></li>
                <li><a href="list.php">Manage Quiz</a></li>
            </ul><?php
            // echo '<br> <a href="user_logout.php">Logout</a>';
        }
        else if ($_SESSION["role"] == "student"){
            //include or redirect to student page layout.html
            // echo "Welcome, " . $_SESSION['fullname'] . "<br>";
            // echo "This page is for students. <br>";
            ?>
            <!-- <ul>Menu: -->
                <!-- <li><a href="list.php">View Quiz</a></li>
                <li><a href="list.php">View Class</a></li>
                <li><a href="edit_user.php">Manage Profile</a></li> -->
            <!-- </ul> -->
            <?php
            // echo '<br> <a href="user_logout.php">Logout</a>';
        }
        else if ($_SESSION["role"] == "educator"){
            //include or redirect to educator page layout.html
            // echo "Welcome, " . $_SESSION['fullname'] . "<br>";
            // echo "This page is for educators. <br>";
            ?>
            <!-- <ul>Menu:
                <li><a href="list.php">View Quiz</a></li>
                <li><a href="list.php">Manage Class</a></li>
                <li><a href="educator_manage_acc.php">Manage Profile</a></li>
            </ul> -->
            <?php
            // echo '<br> <a href="user_logout.php">Logout</a>';
        }
    }
    else {
        include "guestpage.html";
    }
    ?>

    <header>
        <div id="dashboard">
            <div id="logodiv">
                <img src="cold, smooth & tasty..png" alt="logo" id="logo">
            </div>

            <div id="nav">
                <ul>
                    <li>
                        Quiz
                        <?php
                        if ($_SESSION['role'] === "student"){ ?>
                        <ul>
                            <li><a href="all_quiz.php?id=Standard" style="color: white; text-decoration: none;">Standard Quizzes</a></li>
                            <li><a href="all_quiz.php?id=Others" style="color: white; text-decoration: none;">Other Quizzes</a></li> 
                        </ul>  
                        <?php }
                        else if ($_SESSION['role'] === "educator") { ?>
                        <ul>
                            <li><a href="all_quiz.php?id=standard" style="color: white; text-decoration: none;">Standard Quizzes</a></li>
                            <li><a href="all_quiz.php?id=MyQuiz" style="color: white; text-decoration: none;">My Quizzes</a></li>
                            <li><a href="all_quiz.php?id=others" style="color: white; text-decoration: none;">Other Quizzes</a></li>
                        </ul>
                        <?php } ?>
                    </li>
                    <?php
                    if ($_SESSION['role'] === "student") {
                        ?><li>
                        Results
                        <ul>
                            <li><a href="view_result.php" style="color: white; text-decoration: none;">View Results</a></li>
                        </ul>
                    </li><?php
                    }?>
                    <li>
                        My Classes<?php
                        if ($_SESSION['role'] === "student"){ ?>
                        <ul>
                            <li><a href="view_class.php" style="color: white; text-decoration: none;">View My Classes</a></li>
                        </ul>  
                        <?php }
                        else if ($_SESSION['role'] === "educator") { ?>
                        <ul>
                            <li><a href="view_class.php" style="color: white; text-decoration: none;">View My Classes</a></li>
                        </ul>
                        <?php } ?>
                    </li>
                    <li>
                        My Profile
                        <ul>
                            <li><a href="edit_user.php" style="color: white; text-decoration: none;">Manage Profile</a></li>
                        </ul>
                    </li>
                    <li>
                        Help
                        <ul>
                            <li><a href="aboutus.html" style="color: white; text-decoration: none;">About Us</a></li>
                            <li><a href="contactus.html" style="color: white; text-decoration: none;">Contact Us</a></li>
                            <li><a href="FAQs.html" style="color: white; text-decoration: none">FAQs</a></li>
                        </ul>
                    </li>
                </ul>
            </div>

            <div id='logout'>
                <button id='logoutbtn'>
                    <?php
                        echo '<a href="user_logout.php" style="text-decoration: none; color: black;">Log Out</a>';
                    ?>
                </button>
            </div>

            <div id="profile">
                <img src="Untitled design.png" alt="pic" style="width: 200px;">
            </div>
        </div>
    </header>

    <div id='imagecontainer'>
        <div id='slidingimage'>
            <div class="slideshow-container">

                <div class="mySlides fade">
                    <img src="Start You Journey On EduQuiz.png" alt="pic    ">
                </div>

                <div class="mySlides fade">
                    <img src="celebrate.png" alt="pic">
                </div>

                <div class="mySlides fade">
                    <img src="functions.png" alt="pic">
                </div>

                <a class="prev" onclick="plusSlides(-1)">❮</a>
                <a class="next" onclick="plusSlides(1)">❯</a>

            </div>
                <br>

                <div style="text-align:center">
                    <span class="dot" onclick="currentSlide(1)"></span> 
                    <span class="dot" onclick="currentSlide(2)"></span> 
                    <span class="dot" onclick="currentSlide(3)"></span> 
                </div>

                <script>
                    let slideIndex = 1;
                    showSlides(slideIndex);

                    function plusSlides(n) {
                    showSlides(slideIndex += n);
                    }

                    function currentSlide(n) {
                    showSlides(slideIndex = n);
                    }

                    function showSlides(n) {
                    let i;
                    let slides = document.getElementsByClassName("mySlides");
                    let dots = document.getElementsByClassName("dot");
                    if (n > slides.length) {slideIndex = 1}    
                    if (n < 1) {slideIndex = slides.length}
                    for (i = 0; i < slides.length; i++) {
                        slides[i].style.display = "none";  
                    }
                    for (i = 0; i < dots.length; i++) {
                        dots[i].className = dots[i].className.replace(" active", "");
                    }
                    slides[slideIndex-1].style.display = "block";  
                    dots[slideIndex-1].className += " active";
                    }
                </script>
        </div>
    </div>

    <footer>
        <div>
            <img id="footerpic" src="cold, smooth & tasty..png" alt=".png">
        </div>

        <div id="copyright">
            <div id="copy1">
                <p>EduQuiz is trademark and licensed to EduQuiz Assignment Group. Copyright © 2024 <br>WDT Group. All rights reserved</p>
            </div>
            
            <div id="copy2">
                <p>Privacy| Terms & Conditions</p>
            </div>
        </div>
    </footer>
</body>
</html>