<?php
include 'db.php';

$id=$_GET['id'];

$conn->query("DELETE FROM applicants
WHERE applicant_id='$id'");

header("Location: admin_dashboard.php");
?>
