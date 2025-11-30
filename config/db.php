<?php
$host = "localhost";     // host database
$user = "root";          // username MySQL (default XAMPP)
$pass = "";              // password MySQL (kosong jika pakai XAMPP)
$db   = "homestay";      // nama database kamu

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
