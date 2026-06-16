<?php
session_start();
include '../koneksi.php';

if($_SESSION['role'] != 'guru'){
header("Location: ../dashboard.php");
exit;
}

if(isset($_POST['simpan'])){

$id = $_POST['id'];
$nilai = $_POST['nilai'];
$komentar = $_POST['komentar'];

mysqli_query($conn,"UPDATE pengumpulan 
SET nilai='$nilai', komentar='$komentar'
WHERE id='$id'");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Penilaian</title>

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

<a href="tugas.php">
<i class="fa fa-book"></i>
Kelola Tugas
</a>

<a href="nilai.php" class="active">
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
<h1>Penilaian Tugas</h1>
<p>Berikan nilai dan komentar untuk siswa</p>
</div>

</div>

<!-- TABLE -->
<div class="table-responsive">

<table>

<tr>
<th>No</th>
<th>Nama Siswa</th>
<th>File</th>
<th>Nilai</th>
<th>Komentar</th>
<th>Aksi</th>
</tr>

<?php
$no=1;

$data=mysqli_query($conn,"
SELECT pengumpulan.*, users.name
FROM pengumpulan
JOIN users ON pengumpulan.siswa_id = users.id
");

while($d=mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++; ?></td>
<td><?= $d['name']; ?></td>

<td>
<a href="../uploads/<?= $d['file_tugas']; ?>" target="_blank">
Lihat File
</a>
</td>

<td><?= $d['nilai'] ?: '-' ?></td>
<td><?= $d['komentar'] ?: '-' ?></td>

<td>

<form method="POST">

<input type="hidden" name="id" value="<?= $d['id']; ?>">

<input type="number" name="nilai" placeholder="Nilai" required>

<input type="text" name="komentar" placeholder="Komentar" required>

<button type="submit" name="simpan">
<i class="fa fa-save"></i>
Simpan
</button>

</form>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>
</div>

</body>
</html>