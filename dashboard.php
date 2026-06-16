<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['nama']) || !isset($_SESSION['role'])){
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];

/* ===============================
   ADMIN STATISTIK
================================= */
$totalUser  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM users"))[0];
$totalGuru  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM users WHERE role='guru'"))[0];
$totalSiswa = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM users WHERE role='siswa'"))[0];

/* ===============================
   DEFAULT GURU VALUE
================================= */
$totalTugas  = 0;
$totalKumpul = 0;
$sudahNilai  = 0;
$belumNilai  = 0;

/* ===============================
   KHUSUS GURU
================================= */
if($role == "guru"){

    $id_guru = $_SESSION['id'];

    $totalTugas = mysqli_fetch_row(mysqli_query($conn,
        "SELECT COUNT(*) FROM tugas WHERE guru_id='$id_guru'"
    ))[0];

    $totalKumpul = mysqli_fetch_row(mysqli_query($conn,
        "SELECT COUNT(*) FROM pengumpulan
         JOIN tugas ON pengumpulan.tugas_id = tugas.id
         WHERE tugas.guru_id='$id_guru'"
    ))[0];

    $sudahNilai = mysqli_fetch_row(mysqli_query($conn,
        "SELECT COUNT(*) FROM pengumpulan
         JOIN tugas ON pengumpulan.tugas_id = tugas.id
         WHERE tugas.guru_id='$id_guru'
         AND nilai IS NOT NULL AND nilai != ''"
    ))[0];

    $belumNilai = mysqli_fetch_row(mysqli_query($conn,
        "SELECT COUNT(*) FROM pengumpulan
         JOIN tugas ON pengumpulan.tugas_id = tugas.id
         WHERE tugas.guru_id='$id_guru'
         AND (nilai IS NULL OR nilai = '')"
    ))[0];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link rel="stylesheet" href="style.css">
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
<span><?= strtoupper($role); ?></span>
</div>

<div class="menu-title">MENU</div>

<a href="dashboard.php" class="active">
<i class="fa fa-home"></i> Dashboard
</a>

<?php if($role=="admin"){ ?>
<a href="admin/user.php">
<i class="fa fa-users"></i> Kelola User
</a>
<?php } ?>

<?php if($role=="guru"){ ?>
<a href="guru/tugas.php">
<i class="fa fa-book"></i> Kelola Tugas
</a>
<a href="guru/nilai.php">
<i class="fa fa-star"></i> Penilaian
</a>
<?php } ?>

<?php if($role=="siswa"){ ?>
<a href="siswa/upload.php">
<i class="fa fa-upload"></i> Upload Tugas
</a>
<a href="siswa/nilai.php">
<i class="fa fa-file"></i> Nilai Saya
</a>
<?php } ?>

<a href="logout.php">
<i class="fa fa-sign-out-alt"></i> Logout
</a>

</div>

<!-- CONTENT -->
<div class="content">

<div class="topbar">
<div>
<h1>Dashboard</h1>
<p>Selamat datang kembali, <?= $_SESSION['nama']; ?> 👋</p>
</div>
</div>

<div class="cards">

<?php if($role=="admin"){ ?>

<div class="card card1">
<i class="fa fa-users"></i>
<div>
<h2><?= $totalUser; ?></h2>
<p>Total User</p>
</div>
</div>

<div class="card card2">
<i class="fa fa-user-tie"></i>
<div>
<h2><?= $totalGuru; ?></h2>
<p>Total Guru</p>
</div>
</div>

<div class="card card3">
<i class="fa fa-user-graduate"></i>
<div>
<h2><?= $totalSiswa; ?></h2>
<p>Total Siswa</p>
</div>
</div>

<?php } ?>

<?php if($role=="guru"){ ?>

<div class="card card1">
<i class="fa fa-book"></i>
<div>
<h2><?= $totalTugas; ?></h2>
<p>Total Tugas</p>
</div>
</div>

<div class="card card2">
<i class="fa fa-upload"></i>
<div>
<h2><?= $totalKumpul; ?></h2>
<p>Sudah Mengumpul</p>
</div>
</div>

<div class="card card3">
<i class="fa fa-check-circle"></i>
<div>
<h2><?= $sudahNilai; ?></h2>
<p>Sudah Dinilai</p>
</div>
</div>

<div class="card card4">
<i class="fa fa-clock"></i>
<div>
<h2><?= $belumNilai; ?></h2>
<p>Belum Dinilai</p>
</div>
</div>

<?php } ?>

<?php if($role=="siswa"){ ?>

<a href="siswa/mapel.php?mapel=Proyek TI" class="card card1">
<div>
<h2>📘 Proyek TI</h2>
<p>Lihat tugas</p>
</div>
</a>

<a href="siswa/mapel.php?mapel=Basis Data" class="card card2">
<div>
<h2>💾 Basis Data</h2>
<p>Lihat tugas</p>
</div>
</a>

<a href="siswa/mapel.php?mapel=Pemrograman Web" class="card card3">
<div>
<h2>🌐 Pemrograman Web</h2>
<p>Lihat tugas</p>
</div>
</a>

<a href="siswa/mapel.php?mapel=Jaringan Komputer" class="card card4">
<div>
<h2>🖥 Jaringan Komputer</h2>
<p>Lihat tugas</p>
</div>
</a>

<?php } ?>

</div>

</div>
</div>

</body>
</html>