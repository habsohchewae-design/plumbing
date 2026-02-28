<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname ="todolist";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if(!$conn){
    die("Error Connect");
}
?>