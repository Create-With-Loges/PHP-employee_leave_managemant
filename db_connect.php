<?php

$servername = "localhost";
$username = "root";
$password="";
$dbname = "staff_leave";

$conn = new mysqli($servername, $username, $password, $dbname);
if($conn->connect_error){
    die("technical Error". $conn->connect_error);
}
?>