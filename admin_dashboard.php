<?php
include 'db.php';
if(!isset($_SESSION['admin'])) header("Location: admin_login.php");
?>

<link rel="stylesheet" href="style.css">

<div class="container wide">

<h2>Admin Dashboard</h2>

<a class="btn admin" href="logout.php">Logout</a>

<table>

<tr>
<th>Name</th>
<th>Index Number</th>
<th>Admission Number</th>
<th>Status</th>
<th>Action</th>
</tr>


<?php
$res=$conn->query("SELECT * FROM applicants");

while($row=$res->fetch_assoc()){

echo "<tr>
<td>{$row['full_name']}</td>
<td>{$row['index_number']}</td>
<td>{$row['admission_number']}</td>
<td>{$row['status']}</td>
<td>
<a href='approve.php?id={$row['applicant_id']}'>Approve</a>
<a href='delete.php?id={$row['applicant_id']}'>Delete</a>
</td>
</tr>";

}
?>

</table>

</div>
