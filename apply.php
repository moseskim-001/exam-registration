<?php include 'db.php'; ?>

<link rel="stylesheet" href="style.css">

<div class="container">

<h2>Exam Application Form</h2>

<form name="exam" method="POST" action="submit.php">

<fieldset style="width:40%;">
<label>Full Name</label>
<input type="text" name="name" required>

<label>Full Name</label>
<input type="text" name="name" required>

<label>Admission Number</label>
<input type="text" name="admission_number" required>

<label>Department</label>
<select name="department">
<?php
$res=$conn->query("SELECT * FROM departments");
while($row=$res->fetch_assoc()){
echo "<option value='{$row['dept_id']}'>{$row['dept_name']}</option>";
}
?>
</select>

<label>Course</label>
<select name="course">
<?php
$res=$conn->query("SELECT * FROM courses");
while($row=$res->fetch_assoc()){
echo "<option value='{$row['course_id']}'>{$row['course_name']}</option>";
}
?>
</select>

<label>Exam Series</label>
<select name="series">
<?php
$res=$conn->query("SELECT * FROM exam_series");
while($row=$res->fetch_assoc()){
echo "<option value='{$row['series_id']}'>{$row['series_name']}</option>";
}
?>
</select>

</fieldset>

<br>

<fieldset>
<button onclick="return confirm('Submit Application?')" type="submit">
SUBMIT
</button>
</fieldset>

</form>

</div>
