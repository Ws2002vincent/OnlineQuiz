<?php
session_start();

if (isset($_SESSION["user_id"]) != null){
    if ($_SESSION["role"] == "Administrator"){
        if (isset($_POST['btnReturn'])) {
            header("Location: admin_index.php");
        }
        else if (isset($_POST['btnAdd'])) {
            header("Location: signup.php");
        }
        ?>
        <!-- html form for filtering criteria -->
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Manage Accounts</title>
            <style>
                header {
                background-color: black;
                height: auto;
                display: flex;
                margin: -8px -8px 0 -8px;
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

                #profile {
                    margin: -5px 0 0 1000px;
                }

                body {
                    background-color: moccasin;
                }

                form {
                    margin-left: 30px;
                    font-weight: bold;
                    font-size: 18px;
                }

                form input[type=submit] {
                    border: 1px solid;
                    border-radius: 2px;
                    background-color: lightgray;
                    font-weight: bold;
                }

                form input[type=submit]:hover {
                    background-color: gray;
                }

                .infoContainer {
                    width: 60%;
                    height: auto;
                    margin: 20px auto;
                    background-color: white;
                    border: 2px solid;
                    border-radius: 5px;
                    padding: 15px;
                }

                .userInfo{
                    text-align: justify;
                    padding: 10px;
                    margin-bottom: 20px;
                    font-size: 18px;
                }
                .buttons {
                    text-align: center;
                }
                button {
                    width: 20%;
                    border: 1px solid;
                    border-radius: 3px;
                    height: 30px;
                    font-weight: bold;
                    font-size: 14px;
                    background-color: lightgray;
                }

                button:hover {
                    background-color: gray;
                }

                .no-users {
                    font-size: 20px;
                    margin: 20px 0 0 30px;
                }
            </style>
        </head>
        <body>
        <header>
        <div id="dashboard">
        <div id="logodiv">
                <img src="cold, smooth & tasty..png" alt="logo" id="logo">
            </div>

            <div id="profile">
                <img src="Untitled design.png" alt="pic" style="width: 200px;">
            </div>
        </div>
        </header>

            <h2 style="margin-left: 30px;">Manage User Accounts</h2>
            <!-- Filter selections -->
            <span style="margin-left: 30px; font-size: 20px; font-weight: bold;">Search for users:</span>
            <form action="#" method="post">
                <?php include "db_conn.php"; ?>
                ID: <input type="number" name="filterID">
                Country: 
                <select name="filterCountry">
                    <option value="none">None</option>
                    <?php
                    $query = "SELECT `country` FROM `users`";
                    $result = mysqli_query($connection, $query);
                    if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['country'] . '">' . $row['country'] . '</option>';
                    }
                    } else {
                    echo '<option value="">(No countries available)</option>';
                    }
                    mysqli_close($connection);
                    ?></select>
                    Role: 
                    <select name="filterRole">
                        <option value="none">None</option>
                        <option value="student">Student</option>
                        <option value="educator">Educator</option>
                </select>
                <input type="submit" value="Filter" name="btnFilter">
                <input type="submit" value="Return to Home" name="btnReturn">
                <input type="submit" value="Add New User" name="btnAdd">
            </form>
            <!-- Retrieve data based on filtering criteria -->
            <?php
            if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['btnFilter'])){
                $userID = $_POST["filterID"];
                $userCountry = $_POST["filterCountry"];
                $userRole = $_POST["filterRole"];
                include "db_conn.php";
                if (empty($userID)){
                    if ($userCountry == "none"){
                        $query = "SELECT * FROM `users` WHERE `user_role`='$userRole'";
                    }
                    else if ($userRole == "none") {
                        $query = "SELECT * FROM `users` WHERE `country`='$userCountry'";
                    }
                    else {
                        $query = "SELECT * FROM `users` WHERE `country`='$userCountry' AND `user_role`='$userRole'";
                    }
                }
                else {
                    if (($userCountry == "none") && ($userRole == "none")) {
                        $query = "SELECT * FROM `users` WHERE `user_id`='$userID'";
                    }
                    else if (($userCountry == "none")) {
                        $query = "SELECT * FROM `users` WHERE `user_id`='$userID' AND `user_role`='$userRole'";
                    }
                    else if (($userRole == "none")) {
                        $query = "SELECT * FROM `users` WHERE `user_id`='$userID' AND `country`='$userCountry'";
                    }
                    else {
                        $query = "SELECT * FROM `users` WHERE `user_id`='$userID' AND (`country`='$userCountry' AND `user_role`='$userRole')";
                    }
                }
                $results = mysqli_query($connection, $query);
                if (mysqli_num_rows($results) > 0){
                    ?>
                    <div class="infoContainer">
                            <?php
                            while ($row = mysqli_fetch_assoc($results)) {
                                ?>
                                <div class="userInfo">
                                    <?php
                                    echo "User ID: " . $row["user_id"] . "<br>";
                                    echo "Username: " . $row["username"]. "<br>";
                                    echo "Full Name: " . $row["fullname"]. "<br>";
                                    echo "Email Address: " . $row["email"]. "<br>";
                                    echo "Country: " . $row["country"]. "<br>";
                                    echo "User Role: " . ucfirst($row["user_role"]). "<br><br>";
                                    ?>
                                    <div class="buttons">
                                        <button onclick="window.location.href='admin_edit_user.php?id=<?php echo $row['user_id']; ?>'">Edit User Information</button>
                                        <button onclick="window.location.href='view_result.php?id=<?php echo $row['user_id']; ?>'">View Results History</button>
                                        <?php if ($row['user_role'] == "student"){
                                            ?><button onclick="window.location.href='dlt_user.php?id=<?php echo $row['user_id']; ?>'">Delete User</button><?php
                                        } 
                                        echo "<hr>"; ?>
                                    </div>
                                </div>
                            <?php
                            }
                            mysqli_close($connection);
                            ?>
                    </div>
                    <?php
                }
                else {
                    echo '<div class="no-users">No users found.</div>';
                }
            }
            ?>
        </body>
        </html>
        <?php
    }
}
else {
    header('Location: index.php');
}
?>

