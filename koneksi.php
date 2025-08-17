<?php
$host = 'localhost'; 
$user = 'root'; 
$password = ''; 
$database = 'sewa_kamera'; 
// Membuat koneksi ke database menggunakan fungsi mysqli_connect
$conn = mysqli_connect($host, $user, $password, $database);

// Mengecek apakah koneksi berhasil
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>
