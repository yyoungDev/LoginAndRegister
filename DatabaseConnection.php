<?php
$hostname = "localhost";
$dbUser = "root";
$dbPassWd = "";
$dbName = "systemlogin";
$conn = mysqli_connect($hostname, $dbUser, $dbPassWd, $dbName);
if (!$conn) {
    die("algo esta errado");
}
?>