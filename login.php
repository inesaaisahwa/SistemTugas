<?php
session_start();
include 'koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_SESSION['nama'])){
header("Location: dashboard.php");
exit;
}

if(isset($_POST['login'])){

$email    = $_POST['email'];
$password = $_POST['password'];

$data = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($data);

if($user){

if($password == $user['password']){

$_SESSION['id']   = $user['id'];
$_SESSION['nama'] = $user['name'];
$_SESSION['role'] = $user['role'];

header("Location: dashboard.php");
exit;

}else{
$error = "Password salah!";
}

}else{
$error = "Email tidak ditemukan!";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Sistem</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

/* BOX LOGIN */
.login-box{
width:350px;
padding:30px;
border-radius:20px;
background:rgba(255,255,255,0.05);
backdrop-filter:blur(15px);
text-align:center;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

/* INPUT */
.input-group{
display:flex;
align-items:center;
background:rgba(255,255,255,0.08);
border-radius:12px;
padding:10px;
margin:10px 0;
}

.input-group i{
margin-right:10px;
}

.input-group input{
border:none;
background:none;
outline:none;
color:white;
width:100%;
}

/* BUTTON */
.login-btn{
width:100%;
padding:12px;
margin-top:10px;
border:none;
border-radius:12px;
background:linear-gradient(135deg,#7c3aed,#2563eb);
color:white;
font-weight:600;
cursor:pointer;
}

/* ERROR */
.error-box{
background:#dc2626;
padding:10px;
border-radius:10px;
margin-bottom:10px;
}
</style>

</head>
<body>

<div class="login-box">

<h2>Login Sistem</h2>
<p>Silakan masuk</p>

<?php if(isset($error)){ ?>
<div class="error-box">
<?= $error; ?>
</div>
<?php } ?>

<form method="POST">

<div class="input-group">
<i class="fa fa-envelope"></i>
<input type="email" name="email" placeholder="Email" required>
</div>

<div class="input-group">
<i class="fa fa-lock"></i>
<input type="password" name="password" placeholder="Password" required>
</div>

<button type="submit" name="login" class="login-btn">
Login
</button>

</form>

</div>

</body>
</html>