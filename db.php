<?php
include 'secrets.php';
$conn = mysqli_connect($dbhost, $dbuser, $dbpassword, $dbname,$dbport);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>