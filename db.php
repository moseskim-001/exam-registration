<?php
$conn = new mysqli("localhost","root","","exam_portal_admin");

if($conn->connect_error){
die("Connection Failed");
}

session_start();
?>
