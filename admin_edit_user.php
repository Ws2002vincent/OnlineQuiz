<?php
session_start();

if (isset($_SESSION["user_id"]) != null){
    //retrieve the user_id

    if ($_SESSION["role"] == "Administrator") {
        $user_id = $_GET['id'];
    }
    else {
        $user_id = $_SESSION['user_id'];
    }

    //variables to store error messages
    $errorUsername = " ";
    $errorPassword = " ";
    $errorFullname = " ";
    $errorEmail = " ";
    $errorRole = " ";
    $errorUpdate ="";
    $noError = true;

    if (isset($_POST["btnUpdProfile"])){
        include "db_conn.php";
        //variables to store user input
        $username = mysqli_real_escape_string($connection, $_POST["txtUsername"]);
        $fullname = mysqli_real_escape_string($connection, $_POST["txtFullname"]);
        $email = mysqli_real_escape_string($connection, $_POST["txtEmail"]);
        $password = mysqli_real_escape_string($connection, $_POST["txtPassword"]);
        $country = mysqli_real_escape_string($connection, $_POST["country"]);
        if (isset($_POST["rdoRole"])){
            $role = mysqli_real_escape_string($connection, $_POST["rdoRole"]);
        }
        else {
            $role = "";
        }

        //user username validation
        if (empty($username)) {
            $errorUsername = "⚠ Username is required";
            $noError = false;
        }
        else if (!preg_match("/^[a-zA-Z][a-zA-Z0-9_-]*$/", $username)){
            $errorUsername = "⚠ Username must start with a letter and can only contain letters, numbers, underscores, and hyphens";
            $noError = false;
        }

        //user password validation
        if (empty($password)) {
            $errorPassword = "⚠ Password is required";
            $noError = false;
        }
        else {
            if (strlen($password) < 8) {
                $errorPassword = "⚠ Password should be at least 8 characters long";
                $noError = false;
            }
        }

        //user fullname validation
        if (empty($fullname)) {
            $errorFullname = "⚠ Fullname is required";
            $noError = false;
        }
        else {
            if(!preg_match("/^[a-zA-Z ]*$/", $fullname)){
                $errorFullname = "⚠ Full name should contain letters and whitespaces only";
                $noError = false;
            }
        }

        //user email validation
        if (empty($email)) {
            $errorEmail = "⚠ Email is required";
            $noError = false;
        }
        else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorEmail = "⚠ Email is invalid";
            $noError = false;
        }

        //user role validation
        if (empty($role)) {
            $errorRole = "⚠ User role is required";
            $noError = false;
        }

        //user successful register
        if ($noError === true) {
            $fullname = ucwords(trim($fullname));
            if ($_SESSION["role"] == "Administrator"){
                $query = "UPDATE `users` SET `username`='$username',`fullname`='$fullname',`email`='$email',`password`='$password',`country`='$country', `user_role`='$role' WHERE `user_id`='$user_id'";
            }
            else {
                $query = "UPDATE `users` SET `username`='$username',`fullname`='$fullname',`email`='$email',`password`='$password',`country`='$country' WHERE `user_id`='$user_id'";
            }            
            if(mysqli_query($connection, $query)){
                header("Location: admin_updating.html");
            }
            else {
                $errorUpdate ="User information update failed, please try again.";
            }
        }
        mysqli_close($connection);
    }
    else if (isset($_POST["btnReturn"])){
        if ($_SESSION["role"] == "Administrator"){
            header("Location: admin_manage_acc.php");
        }
        else {
            header("Location: admin_index.php");
        }
    }?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Profile</title>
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

            #nav {
                color: white;
                font-size: 20px;
                margin: 25px 0 0 400px;
                z-index: 1;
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
                margin: -5px 0 0 380px;
            }

            body {
                background: url('college.png') no-repeat center center fixed;
                background-size: 150% 128%;
                text-align: center;
            }

            form {
                background-color: white;
                border: 3px solid gray;
                border-radius: 5px;
                display: inline-block;
                height: auto;
                text-align: left;
                padding: 20px;
                font-size: 18px;
            }

            form input[type="submit"] {
                width: 100%;
                border-radius: 2px;
                color: white;
                background-color: #5FAADC;
                height: 30px;
                font-weight: bold;
                font-size: 17px;
            }

            form input:hover[type="submit"] {
                background-color: #2492DC;
            }

            .error_msg{
                color: red;
                margin: 10px;
            }

            form input[type="text"],
            form input[type="email"],
            form input[type="password"] {
                border: none;
                border-bottom: 1px solid gray;
                margin-bottom: 15px;
                width: 100%;
            }

            h2 {
                font-size: 40px;
                color: white;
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

            //hide error messages after 6 seconds
            setTimeout(function() {
                var errorMsg = document.getElementsByClassName("error_msg");
                for (var i = 0; i < errorMsg.length; i++) {
                    errorMsg[i].style.display = "none"; }}, 7000);
        </script>

    </head>

    <body>
    <header>
        <div id="dashboard">
        <div id="logodiv">
                <img src="cold, smooth & tasty..png" alt="logo" id="logo">
            </div>

            <div id="nav">
                <ul>
                    <li>
                        Manage
                        <ul>
                            <li><a href="list.php" style="color: white; text-decoration: none;">Manage Quiz</a></li>
                            <li><a href="admin_manage_acc.php" style="color: white; text-decoration: none;">Manage User Accounts</a></li>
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

            <div id="profile">
                <img src="Untitled design.png" alt="pic" style="width: 200px;">
            </div>
        </div>
        </header>

        <h2>Edit User Profile</h2>
        <?php
        include 'db_conn.php';
        $query = "SELECT * FROM `users` WHERE `user_id`='$user_id'";
        $results = mysqli_query($connection, $query);
        if (mysqli_num_rows($results) == 1) {
            $row = mysqli_fetch_assoc($results); ?>
            <form action="#" method="post">
                <span style='font-weight: bold; font-size: 18px;'>User ID: <?php echo $row['user_id']; ?><br><br></span>

                Username: <input type="text" name="txtUsername" value="<?php echo $row['username'];?>">
                <span class="error_msg"> <?php echo $errorUsername; ?></span><br>

                Password: 
                <div style='display: flex; align-items: center;'>
                    <input type="password" name="txtPassword" id="txtPassword" value="<?php echo $row['password'];?>">
                    <button type="button" onclick="viewPassword()" id="viewButton" style='margin-top: -18px;'>Show</button>
                </div>
                <span class="error_msg"> <?php echo $errorPassword; ?></span><br>
                
                Full Name: <input type="text" name="txtFullname" value="<?php echo $row['fullname'];?>">
                <span class="error_msg"> <?php echo $errorFullname; ?></span><br>

                Email: <input type="email" name="txtEmail" value="<?php echo $row['email'];?>">
                <span class="error_msg"> <?php echo $errorEmail; ?></span><br>

                Country: <?php echo $row['country'] . " to "; ?><br>
                <select name="country">
                <option value="Afghanistan">Afghanistan</option>
                <option value="Åland Islands">Åland Islands</option>
                <option value="Albania">Albania</option>
                <option value="Algeria">Algeria</option>
                <option value="American Samoa">American Samoa</option>
                <option value="Andorra">Andorra</option>
                <option value="Angola">Angola</option>
                <option value="Anguilla">Anguilla</option>
                <option value="Antarctica">Antarctica</option>
                <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                <option value="Argentina">Argentina</option>
                <option value="Armenia">Armenia</option>
                <option value="Aruba">Aruba</option>
                <option value="Australia">Australia</option>
                <option value="Austria">Austria</option>
                <option value="Azerbaijan">Azerbaijan</option>
                <option value="Bahamas">Bahamas</option>
                <option value="Bahrain">Bahrain</option>
                <option value="Bangladesh">Bangladesh</option>
                <option value="Barbados">Barbados</option>
                <option value="Belarus">Belarus</option>
                <option value="Belgium">Belgium</option>
                <option value="Belize">Belize</option>
                <option value="Benin">Benin</option>
                <option value="Bermuda">Bermuda</option>
                <option value="Bhutan">Bhutan</option>
                <option value="Bolivia">Bolivia</option>
                <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                <option value="Botswana">Botswana</option>
                <option value="Bouvet Island">Bouvet Island</option>
                <option value="Brazil">Brazil</option>
                <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
                <option value="Brunei Darussalam">Brunei Darussalam</option>
                <option value="Bulgaria">Bulgaria</option>
                <option value="Burkina Faso">Burkina Faso</option>
                <option value="Burundi">Burundi</option>
                <option value="Cambodia">Cambodia</option>
                <option value="Cameroon">Cameroon</option>
                <option value="Canada">Canada</option>
                <option value="Cape Verde">Cape Verde</option>
                <option value="Cayman Islands">Cayman Islands</option>
                <option value="Central African Republic">Central African Republic</option>
                <option value="Chad">Chad</option>
                <option value="Chile">Chile</option>
                <option value="China">China</option>
                <option value="Christmas Island">Christmas Island</option>
                <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                <option value="Colombia">Colombia</option>
                <option value="Comoros">Comoros</option>
                <option value="Congo">Congo</option>
                <option value="Congo, The Democratic Republic of The">Congo, The Democratic Republic of The</option>
                <option value="Cook Islands">Cook Islands</option>
                <option value="Costa Rica">Costa Rica</option>
                <option value="Cote D'ivoire">Cote D'ivoire</option>
                <option value="Croatia">Croatia</option>
                <option value="Cuba">Cuba</option>
                <option value="Cyprus">Cyprus</option>
                <option value="Czech Republic">Czech Republic</option>
                <option value="Denmark">Denmark</option>
                <option value="Djibouti">Djibouti</option>
                <option value="Dominica">Dominica</option>
                <option value="Dominican Republic">Dominican Republic</option>
                <option value="Ecuador">Ecuador</option>
                <option value="Egypt">Egypt</option>
                <option value="El Salvador">El Salvador</option>
                <option value="Equatorial Guinea">Equatorial Guinea</option>
                <option value="Eritrea">Eritrea</option>
                <option value="Estonia">Estonia</option>
                <option value="Ethiopia">Ethiopia</option>
                <option value="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
                <option value="Faroe Islands">Faroe Islands</option>
                <option value="Fiji">Fiji</option>
                <option value="Finland">Finland</option>
                <option value="France">France</option>
                <option value="French Guiana">French Guiana</option>
                <option value="French Polynesia">French Polynesia</option>
                <option value="French Southern Territories">French Southern Territories</option>
                <option value="Gabon">Gabon</option>
                <option value="Gambia">Gambia</option>
                <option value="Georgia">Georgia</option>
                <option value="Germany">Germany</option>
                <option value="Ghana">Ghana</option>
                <option value="Gibraltar">Gibraltar</option>
                <option value="Greece">Greece</option>
                <option value="Greenland">Greenland</option>
                <option value="Grenada">Grenada</option>
                <option value="Guadeloupe">Guadeloupe</option>
                <option value="Guam">Guam</option>
                <option value="Guatemala">Guatemala</option>
                <option value="Guernsey">Guernsey</option>
                <option value="Guinea">Guinea</option>
                <option value="Guinea-bissau">Guinea-bissau</option>
                <option value="Guyana">Guyana</option>
                <option value="Haiti">Haiti</option>
                <option value="Heard Island and Mcdonald Islands">Heard Island and Mcdonald Islands</option>
                <option value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
                <option value="Honduras">Honduras</option>
                <option value="Hong Kong">Hong Kong</option>
                <option value="Hungary">Hungary</option>
                <option value="Iceland">Iceland</option>
                <option value="India">India</option>
                <option value="Indonesia">Indonesia</option>
                <option value="Iran, Islamic Republic of">Iran, Islamic Republic of</option>
                <option value="Iraq">Iraq</option>
                <option value="Ireland">Ireland</option>
                <option value="Isle of Man">Isle of Man</option>
                <option value="Israel">Israel</option>
                <option value="Italy">Italy</option>
                <option value="Jamaica">Jamaica</option>
                <option value="Japan">Japan</option>
                <option value="Jersey">Jersey</option>
                <option value="Jordan">Jordan</option>
                <option value="Kazakhstan">Kazakhstan</option>
                <option value="Kenya">Kenya</option>
                <option value="Kiribati">Kiribati</option>
                <option value="Korea, Democratic People's Republic of">Korea, Democratic People's Republic of</option>
                <option value="Korea, Republic of">Korea, Republic of</option>
                <option value="Kuwait">Kuwait</option>
                <option value="Kyrgyzstan">Kyrgyzstan</option>
                <option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
                <option value="Latvia">Latvia</option>
                <option value="Lebanon">Lebanon</option>
                <option value="Lesotho">Lesotho</option>
                <option value="Liberia">Liberia</option>
                <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
                <option value="Liechtenstein">Liechtenstein</option>
                <option value="Lithuania">Lithuania</option>
                <option value="Luxembourg">Luxembourg</option>
                <option value="Macao">Macao</option>
                <option value="Macedonia, The Former Yugoslav Republic of">Macedonia, The Former Yugoslav Republic of</option>
                <option value="Madagascar">Madagascar</option>
                <option value="Malawi">Malawi</option>
                <option value="Malaysia">Malaysia</option>
                <option value="Maldives">Maldives</option>
                <option value="Mali">Mali</option>
                <option value="Malta">Malta</option>
                <option value="Marshall Islands">Marshall Islands</option>
                <option value="Martinique">Martinique</option>
                <option value="Mauritania">Mauritania</option>
                <option value="Mauritius">Mauritius</option>
                <option value="Mayotte">Mayotte</option>
                <option value="Mexico">Mexico</option>
                <option value="Micronesia, Federated States of">Micronesia, Federated States of</option>
                <option value="Moldova, Republic of">Moldova, Republic of</option>
                <option value="Monaco">Monaco</option>
                <option value="Mongolia">Mongolia</option>
                <option value="Montenegro">Montenegro</option>
                <option value="Montserrat">Montserrat</option>
                <option value="Morocco">Morocco</option>
                <option value="Mozambique">Mozambique</option>
                <option value="Myanmar">Myanmar</option>
                <option value="Namibia">Namibia</option>
                <option value="Nauru">Nauru</option>
                <option value="Nepal">Nepal</option>
                <option value="Netherlands">Netherlands</option>
                <option value="Netherlands Antilles">Netherlands Antilles</option>
                <option value="New Caledonia">New Caledonia</option>
                <option value="New Zealand">New Zealand</option>
                <option value="Nicaragua">Nicaragua</option>
                <option value="Niger">Niger</option>
                <option value="Nigeria">Nigeria</option>
                <option value="Niue">Niue</option>
                <option value="Norfolk Island">Norfolk Island</option>
                <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                <option value="Norway">Norway</option>
                <option value="Oman">Oman</option>
                <option value="Pakistan">Pakistan</option>
                <option value="Palau">Palau</option>
                <option value="Palestinian Territory, Occupied">Palestinian Territory, Occupied</option>
                <option value="Panama">Panama</option>
                <option value="Papua New Guinea">Papua New Guinea</option>
                <option value="Paraguay">Paraguay</option>
                <option value="Peru">Peru</option>
                <option value="Philippines">Philippines</option>
                <option value="Pitcairn">Pitcairn</option>
                <option value="Poland">Poland</option>
                <option value="Portugal">Portugal</option>
                <option value="Puerto Rico">Puerto Rico</option>
                <option value="Qatar">Qatar</option>
                <option value="Reunion">Reunion</option>
                <option value="Romania">Romania</option>
                <option value="Russian Federation">Russian Federation</option>
                <option value="Rwanda">Rwanda</option>
                <option value="Saint Helena">Saint Helena</option>
                <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                <option value="Saint Lucia">Saint Lucia</option>
                <option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                <option value="Saint Vincent and The Grenadines">Saint Vincent and The Grenadines</option>
                <option value="Samoa">Samoa</option>
                <option value="San Marino">San Marino</option>
                <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                <option value="Saudi Arabia">Saudi Arabia</option>
                <option value="Senegal">Senegal</option>
                <option value="Serbia">Serbia</option>
                <option value="Seychelles">Seychelles</option>
                <option value="Sierra Leone">Sierra Leone</option>
                <option value="Singapore">Singapore</option>
                <option value="Slovakia">Slovakia</option>
                <option value="Slovenia">Slovenia</option>
                <option value="Solomon Islands">Solomon Islands</option>
                <option value="Somalia">Somalia</option>
                <option value="South Africa">South Africa</option>
                <option value="South Georgia and The South Sandwich Islands">South Georgia and The South Sandwich Islands</option>
                <option value="Spain">Spain</option>
                <option value="Sri Lanka">Sri Lanka</option>
                <option value="Sudan">Sudan</option>
                <option value="Suriname">Suriname</option>
                <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                <option value="Swaziland">Swaziland</option>
                <option value="Sweden">Sweden</option>
                <option value="Switzerland">Switzerland</option>
                <option value="Syrian Arab Republic">Syrian Arab Republic</option>
                <option value="Taiwan">Taiwan</option>
                <option value="Tajikistan">Tajikistan</option>
                <option value="Tanzania, United Republic of">Tanzania, United Republic of</option>
                <option value="Thailand">Thailand</option>
                <option value="Timor-leste">Timor-leste</option>
                <option value="Togo">Togo</option>
                <option value="Tokelau">Tokelau</option>
                <option value="Tonga">Tonga</option>
                <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                <option value="Tunisia">Tunisia</option>
                <option value="Turkey">Turkey</option>
                <option value="Turkmenistan">Turkmenistan</option>
                <option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
                <option value="Tuvalu">Tuvalu</option>
                <option value="Uganda">Uganda</option>
                <option value="Ukraine">Ukraine</option>
                <option value="United Arab Emirates">United Arab Emirates</option>
                <option value="United Kingdom">United Kingdom</option>
                <option value="United States">United States</option>
                <option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
                <option value="Uruguay">Uruguay</option>
                <option value="Uzbekistan">Uzbekistan</option>
                <option value="Vanuatu">Vanuatu</option>
                <option value="Venezuela">Venezuela</option>
                <option value="Viet Nam">Viet Nam</option>
                <option value="Virgin Islands, British">Virgin Islands, British</option>
                <option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option>
                <option value="Wallis and Futuna">Wallis and Futuna</option>
                <option value="Western Sahara">Western Sahara</option>
                <option value="Yemen">Yemen</option>
                <option value="Zambia">Zambia</option>
                <option value="Zimbabwe">Zimbabwe</option>
                </select><br><br>
                
                <?php
                if ($_SESSION["role"] == "Administrator"){
                    ?>
                    User Role: <label><input type="radio" name="rdoRole" value="student" <?php if ($row['user_role'] == 'student') echo 'checked'; ?>>Student</label>
                    <label><input type="radio" name="rdoRole" value="educator" <?php if ($row['user_role'] == 'educator') echo 'checked'; ?>>Educator</label>
                    <span class="error_msg"> <?php echo $errorRole; ?></span><br> <?php
                }
                else { ?>
                    User Role: <?php echo ucfirst($row['user_role']); ?><br> 
                    <label><input type="hidden" name="rdoRole" value="student" <?php if ($row['user_role'] == 'student') echo 'checked'; ?>></label>
                    <label><input type="hidden" name="rdoRole" value="educator" <?php if ($row['user_role'] == 'educator') echo 'checked'; ?>></label> <?php } ?>
                <br>
                <div id='buttoncontainer'>
                    <input type="submit" value="Update User Information" name="btnUpdProfile"><br><br>
                    <input type="submit" value="Return" name="btnReturn">
                </div>
                <br><span class="error_msg"> <?php echo $errorUpdate; ?></span>
            </form> <?php
            mysqli_close($connection);
        } ?>
    </body>
    </html>
<?php }
else {
    header('Location: index.php');
}

