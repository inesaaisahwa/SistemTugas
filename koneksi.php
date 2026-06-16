<?php
/* =========================
   KONEKSI DATABASE
========================= */
$conn = mysqli_connect("localhost","root","","sistem_tugas");

if(!$conn){
die("Koneksi gagal: " . mysqli_connect_error());
}

/* =========================
   SESSION START
========================= */
if(session_status() == PHP_SESSION_NONE){
session_start();
}

/* =========================
   SESSION SECURITY
========================= */

// Waktu timeout (30 menit)
$timeout = 1800;

// Cek apakah user sudah login
if(isset($_SESSION['nama'])){

// Cek aktivitas terakhir
if(isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)){

// Jika lewat waktu -> logout otomatis
session_unset();
session_destroy();

header("Location: login.php?timeout=1");
exit;
}

// Update waktu aktivitas
$_SESSION['last_activity'] = time();

}

/* =========================
   FUNCTION CEK LOGIN
========================= */
function cek_login(){

if(!isset($_SESSION['nama'])){
header("Location: login.php");
exit;
}

}
?>