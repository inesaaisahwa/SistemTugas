<?php
session_start();
include '../koneksi.php';

if($_SESSION['role'] != 'guru'){
header("Location: ../dashboard.php");
exit;
}

if(isset($_POST['simpan'])){

$guru_id = $_SESSION['id'];
$mapel = $_POST['mapel'];
$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];
$deadline = $_POST['deadline'];

mysqli_query($conn,"INSERT INTO tugas(guru_id,mapel,judul,deskripsi,deadline)
VALUES('$guru_id','$mapel','$judul','$deskripsi','$deadline')");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Kelola Tugas</title>

<link rel="stylesheet" href="../style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="container">

<!-- SIDEBAR -->
<div class="sidebar">

<!-- LOGO -->
<div class="logo-box">

<h2>
<i class="fa fa-chalkboard-teacher"></i>
Sistem Guru
</h2>

<p>E-Learning Modern</p>

</div>

<!-- PROFILE -->
<div class="profile">

<div class="avatar">
<i class="fa fa-user"></i>
</div>

<h3><?= $_SESSION['nama']; ?></h3>

<span>GURU</span>

</div>

<!-- MENU -->
<div class="menu-title">MENU</div>

<a href="../dashboard.php">
<i class="fa fa-home"></i>
Dashboard
</a>

<a href="tugas.php" class="active">
<i class="fa fa-book"></i>
Kelola Tugas
</a>

<a href="nilai.php">
<i class="fa fa-star"></i>
Penilaian
</a>

<a href="../logout.php">
<i class="fa fa-sign-out-alt"></i>
Logout
</a>

</div>

<!-- CONTENT -->
<div class="content">

<!-- TOPBAR -->
<div class="topbar">

<div>
<h1>Kelola Tugas</h1>
<p>Buat dan tambah tugas untuk siswa</p>
</div>

</div>

<!-- FORM -->
<form method="POST">

<select name="mapel" required>

<option value="">
Pilih Mata Pelajaran
</option>

<option>
Proyek TI
</option>

<option>
Basis Data
</option>

<option>
Pemrograman Web
</option>

<option>
Jaringan Komputer
</option>

</select>

<input
type="text"
name="judul"
placeholder="Judul Tugas"
required>

<textarea
name="deskripsi"
placeholder="Deskripsi Tugas">
</textarea>

<input
type="date"
name="deadline"
required>

<button type="submit" name="simpan">

<i class="fa fa-save"></i>
Simpan Tugas

</button>

</form>

</div>
</div>

</body>
</html>