<?php
session_start();
include '../koneksi.php';

/* =========================================================
   CEK LOGIN
========================================================= */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa'){
    header("Location: ../dashboard.php");
    exit;
}

/* =========================================================
   VALIDASI MAPEL
========================================================= */
if(!isset($_GET['mapel'])){
    header("Location: ../dashboard.php");
    exit;
}

$mapel = mysqli_real_escape_string($conn,$_GET['mapel']);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($mapel); ?></title>

<link rel="stylesheet" href="../style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="container">

<!-- SIDEBAR -->
<div class="sidebar">

<div class="logo-box">
<h2>
<i class="fa fa-graduation-cap"></i>
Sistem Tugas
</h2>

<p>E-Learning Modern</p>
</div>

<!-- PROFILE -->
<div class="profile">

<div class="avatar">
<i class="fa fa-user"></i>
</div>

<h3><?= $_SESSION['nama']; ?></h3>
<span>SISWA</span>

</div>

<!-- MENU -->
<div class="menu-title">MENU</div>

<a href="../dashboard.php">
<i class="fa fa-home"></i>
Dashboard
</a>

<a href="#" class="active">
<i class="fa fa-book"></i>
<?= htmlspecialchars($mapel); ?>
</a>

<a href="nilai.php">
<i class="fa fa-file"></i>
Nilai Saya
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

<h1>
<?= htmlspecialchars($mapel); ?>
</h1>

<p>
Daftar tugas mata pelajaran
<?= htmlspecialchars($mapel); ?>
</p>

</div>

</div>

<!-- TABLE -->
<div class="table-responsive">

<table>

<thead>
<tr>
<th>No</th>
<th>Judul Tugas</th>
<th>Deskripsi</th>
<th>Deadline</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

$data = mysqli_query($conn,
"SELECT * FROM tugas
WHERE mapel='$mapel'
ORDER BY id DESC");

while($d = mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td>
<?= htmlspecialchars($d['judul']); ?>
</td>

<td>
<?= htmlspecialchars($d['deskripsi']); ?>
</td>

<td>
<?= htmlspecialchars($d['deadline']); ?>
</td>

<td>

<a class="btn-kumpul"
href="upload.php?id=<?= $d['id']; ?>">

<i class="fa fa-upload"></i>
Kumpulkan

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>