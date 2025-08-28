<?php

$servername = "localhost";
$serveruser = "root";
$password = "";
$database = "eduquiz";

$connection = mysqli_connect($servername, $serveruser, $password, $database);

//when connection fails
if($connection === false) {
    die("Connection failed. " . msqli_connect_error());
}

?>