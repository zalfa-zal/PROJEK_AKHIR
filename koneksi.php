<?php

$db_host = "localhost";      
$db_user = "root";         
$db_pass = "";               
$db_name = "toko_kue"; 

$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// CEK KONEKSI BERHASIL ATAU TIDAK
// Kalau gagal, tampilkan pesan error dan hentikan program
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Set karakter encoding ke UTF-8 (supaya bisa pakai bahasa Indonesia dengan benar)
mysqli_set_charset($koneksi, "utf8");

// WAJIB UNTUK SESSION & ROLE
// Memulai session jika belum ada yang berjalan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>