<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa'){
header("Location: ../dashboard.php");
exit;
}

$id_siswa = $_SESSION['id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Nilai Saya</title>

<link rel="stylesheet" href="../style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<div class="container">

<!-- SIDEBAR -->
<div class="sidebar">

<div class="logo-box">
<h2><i class="fa fa-graduation-cap"></i> Sistem Tugas</h2>
<p>E-Learning Modern</p>
</div>

<div class="profile">
<div class="avatar">
<i class="fa fa-user"></i>
</div>

<h3><?= $_SESSION['nama']; ?></h3>
<span>SISWA</span>
</div>

<div class="menu-title">MENU</div>

<a href="../dashboard.php">
<i class="fa fa-home"></i> Dashboard
</a>

<a href="nilai.php" class="active">
<i class="fa fa-file"></i> Nilai Saya
</a>

<a href="../logout.php">
<i class="fa fa-sign-out-alt"></i> Logout
</a>

</div>

<!-- CONTENT -->
<div class="content">

<div class="topbar">
<div>
<h1>Nilai Saya</h1>
<p>Daftar hasil penilaian tugas</p>
</div>
</div>

<table>
<tr>
<th>No</th>
<th>Judul Tugas</th>
<th>File</th>
<th>Nilai</th>
<th>Komentar</th>
<th>Status</th>
</tr>

<?php
$no=1;

$data=mysqli_query($conn,"
SELECT pengumpulan.*, tugas.judul
FROM pengumpulan
JOIN tugas ON pengumpulan.tugas_id = tugas.id
WHERE pengumpulan.siswa_id='$id_siswa'
");

while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $no++; ?></td>

<td><?= $d['judul']; ?></td>

<td>
<a href="../uploads/<?= $d['file_tugas']; ?>" target="_blank">
Lihat File
</a>
</td>

<td><?= $d['nilai'] ? $d['nilai'] : '-'; ?></td>

<td><?= $d['komentar'] ? $d['komentar'] : '-'; ?></td>

<td>
<?php
if($d['nilai']==""){
echo "<span style='color:orange;'>Belum Dinilai</span>";
}else{
echo "<span style='color:lightgreen;'>Sudah Dinilai</span>";
}
?>
</td>

</tr>

<?php } ?>

</table>

</div>
</div>

<!-- AUTO SYNC MODE DARI DASHBOARD -->
<script>
document.addEventListener("DOMContentLoaded", function(){
if(localStorage.getItem("theme") === "light"){
document.body.classList.add("light");
}
});
</script>

</body>
</html>