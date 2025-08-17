<?php
// Informasi koneksi ke database
$host = 'localhost'; // Alamat host database (localhost untuk server lokal)
$user = 'root'; // Nama pengguna untuk mengakses database (default untuk server lokal biasanya 'root')
$password = ''; // Kata sandi untuk pengguna database (kosong untuk pengaturan default server lokal seperti XAMPP atau WAMP)
$database = 'sewa_kamera'; // Nama database yang ingin dihubungkan

// Membuat koneksi ke database menggunakan fungsi mysqli_connect
$conn = mysqli_connect($host, $user, $password, $database);

// Mengecek apakah koneksi berhasil
if (!$conn) {
    // Jika koneksi gagal, hentikan eksekusi script dan tampilkan pesan kesalahan
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Jika koneksi berhasil, variabel $conn dapat digunakan untuk operasi database berikutnya
?>
