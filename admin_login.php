<?php
include 'db.php';

if(isset($_POST['login'])){

$user=$_POST['username'];
$pass=hash('sha256',$_POST['password']);

$res=$conn->query("SELECT * FROM admins
WHERE username='$user' AND password='$pass'");

if($res->num_rows>0){
$_SESSION['admin']=$user;
header("Location: admin_dashboard.php");
}else{
$error="Invalid Login";
}
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">

<h2>Admin Login</h2>

<?php if(isset($error)) echo $error;?>

<form method="POST">
<input name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">
<button name="login">Login</button>
</form>

</div>
