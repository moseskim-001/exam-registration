<?php
include 'db.php';

$name=$_POST['name'];
$index=$_POST['index_number'];
$admission=$_POST['admission_number'];
$dept=$_POST['department'];
$course=$_POST['course'];
$series=$_POST['series'];

$conn->query("INSERT INTO applicants
(full_name,index_number,admission_number,department_id,course_id,series_id)
VALUES('$name','$index','$admission','$dept','$course','$series')");

echo "<script>
alert('Application Submitted Successfully');
window.location='index.php';
</script>";
?>
