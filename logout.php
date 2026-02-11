<?php
include 'db.php';
session_destroy();
header("Location: admin_login.php");
?>
