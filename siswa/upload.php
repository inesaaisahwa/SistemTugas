<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa'){
    header("Location: ../dashboard.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: ../dashboard.php");
    exit;
}

$id_tugas = $_GET['id'];

if(isset($_POST['upload'])){

    $tugas_id = $_POST['tugas_id'];
    $siswa_id = $_SESSION['id'];

    $file = $_FILES['file'];

    if($file['error'] == 0){

        $namaFile = $file['name'];
        $tmp = $file['tmp_name'];

        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        $allowed = ['pdf','doc','docx','ppt','pptx','zip','rar'];

        if(in_array($ext, $allowed)){

            $namaBaru = time() . '_' . $namaFile;

            move_uploaded_file($tmp, "../uploads/" . $namaBaru);

            mysqli_query($conn,"
                INSERT INTO pengumpulan(tugas_id,siswa_id,file_tugas)
                VALUES('$tugas_id','$siswa_id','$namaBaru')
            ");

            echo "<script>
            alert('Tugas berhasil dikirim');
            window.location='nilai.php';
            </script>";

        }else{
            echo "<script>alert('Format file tidak didukung');</script>";
        }

    }else{
        echo "<script>alert('Upload gagal');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Upload Tugas</title>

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

<div class="profile">

<div class="avatar">
<i class="fa fa-user"></i>
</div>

<h3><?= $_SESSION['nama']; ?></h3>
<span>SISWA</span>

</div>

<div class="menu-title">MENU</div>

<a href="../dashboard.php">
<i class="fa fa-home"></i>
Dashboard
</a>

<a href="nilai.php">
<i class="fa fa-star"></i>
Nilai Saya
</a>

<a href="../logout.php">
<i class="fa fa-sign-out-alt"></i>
Logout
</a>

</div>

<!-- CONTENT -->
<div class="content">

<div class="topbar">

<div>
<h1>Upload Tugas</h1>
<p>Kirim file tugas kamu di sini</p>
</div>

</div>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="tugas_id" value="<?= $id_tugas; ?>">

<input type="file" name="file" required>

<button type="submit" name="upload">
<i class="fa fa-paper-plane"></i>
Kirim Tugas
</button>

</form>

</div>

</div>

</body>
</html>