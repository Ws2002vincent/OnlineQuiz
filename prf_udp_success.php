<?php
session_start();
echo "User information successfully updated! Refreshing...";

if ($_SESSION["role"] == "Administrator"){
    //Update success message
    header('Refresh: 3; URL=admin_manage_acc.php');
}
else {
    header('Refresh: 3; URL=edit_user.php');
}
?>