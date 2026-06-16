<?php
session_start();
include '../koneksi.php';

/* ===============================
   CEK LOGIN ADMIN
================================= */
if($_SESSION['role'] != 'admin'){
header("Location: ../dashboard.php");
}

/* ===============================
   TAMBAH USER
================================= */
if(isset($_POST['simpan'])){

$name = mysqli_real_escape_string($conn,$_POST['name']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$password = mysqli_real_escape_string($conn,$_POST['password']);
$role = mysqli_real_escape_string($conn,$_POST['role']);

mysqli_query($conn,"INSERT INTO users(name,email,password,role)
VALUES('$name','$email','$password','$role')");

echo "
<script>
alert('User berhasil ditambahkan');
window.location='user.php';
</script>
";
}

/* ===============================
   HAPUS USER
================================= */
if(isset($_GET['hapus'])){

$id = $_GET['hapus'];

mysqli_query($conn,"DELETE FROM users WHERE id='$id'");

echo "
<script>
alert('User berhasil dihapus');
window.location='user.php';
</script>
";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Kelola User</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="../style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="container">

<!-- =========================================================
     SIDEBAR
========================================================= -->
<div class="sidebar">

<div class="logo-box">

<h2>
<i class="fa fa-user-shield"></i>
Admin Panel
</h2>

<p>Management System</p>

</div>

<div class="profile">

<div class="avatar">
<i class="fa fa-user"></i>
</div>

<h3><?= $_SESSION['nama']; ?></h3>

<span>ADMIN</span>

</div>

<div class="menu-title">MENU</div>

<a href="../dashboard.php">
<i class="fa fa-home"></i>
Dashboard
</a>

<a href="user.php" class="active">
<i class="fa fa-users"></i>
Kelola User
</a>

<a href="../logout.php">
<i class="fa fa-sign-out-alt"></i>
Logout
</a>

</div>

<!-- =========================================================
     CONTENT
========================================================= -->
<div class="content">

<!-- TOPBAR -->
<div class="topbar">

<div>

<h1>Kelola User</h1>

<p>
Admin dapat menambah dan menghapus user
</p>

</div>

</div>

<!-- =========================================================
     FORM TAMBAH USER
========================================================= -->
<div class="card-form">

<form method="POST">

<input type="text"
name="name"
placeholder="Nama User"
required>

<input type="email"
name="email"
placeholder="Email"
required>

<input type="text"
name="password"
placeholder="Password"
required>

<select name="role" required>

<option value="">
Pilih Role
</option>

<option value="guru">
Guru
</option>

<option value="siswa">
Siswa
</option>

</select>

<button type="submit" name="simpan">

<i class="fa fa-plus"></i>
Tambah User

</button>

</form>

</div>

<!-- =========================================================
     TABLE USER
========================================================= -->
<div class="table-responsive">

<table>

<tr>

<th>No</th>
<th>Nama User</th>
<th>Email</th>
<th>Role</th>
<th>Status</th>
<th>Aksi</th>

</tr>

<?php

$no = 1;

$data = mysqli_query($conn,
"SELECT * FROM users ORDER BY id DESC");

while($d = mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td>

<b>
<?= $d['name']; ?>
</b>

</td>

<td>
<?= $d['email']; ?>
</td>

<td>

<?php

if($d['role']=="guru"){

echo "

<span style='
background:#dbeafe;
color:#2563eb;
padding:6px 12px;
border-radius:10px;
font-size:12px;
font-weight:600;
'>

Guru

</span>

";

}else{

echo "

<span style='
background:#ede9fe;
color:#7c3aed;
padding:6px 12px;
border-radius:10px;
font-size:12px;
font-weight:600;
'>

Siswa

</span>

";

}

?>

</td>

<td>

<span style='
background:#dcfce7;
color:#16a34a;
padding:6px 12px;
border-radius:10px;
font-size:12px;
font-weight:600;
'>

Aktif

</span>

</td>

<td>

<a href="?hapus=<?= $d['id']; ?>"
class="btn-hapus"
onclick="return confirm('Yakin ingin menghapus user ini?')">

<i class="fa fa-trash"></i>
Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>
</div>

</body>
</html>