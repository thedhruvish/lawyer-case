<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "lawyer_case_db";

$conn = mysqli_connect($host, $user, $pass, $db_name);

if (!$conn) {
    echo "Connection failed: " . mysqli_connect_error();
}
?>
