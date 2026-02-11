<?php
include 'db.php';

$id=$_GET['id'];

$conn->query("UPDATE applicants SET status='Approved'
WHERE applicant_id='$id'");

header("Location: admin_dashboard.php");
?>
