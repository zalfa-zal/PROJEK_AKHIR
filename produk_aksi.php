<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

// ========== CREATE: TAMBAH DATA ==========
if (isset($_POST['tambah'])) {
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_kue']);
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $query = "INSERT INTO produk (nama_kue, harga, stok) VALUES ('$nama', '$harga', '$stok')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboard.php?pesan=berhasil");
    }
}

// ========== UPDATE: EDIT DATA ==========
if (isset($_POST['edit'])) {
    $id    = $_POST['id'];
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_kue']);
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $query = "UPDATE produk SET nama_kue='$nama', harga='$harga', stok='$stok' WHERE id=$id";
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboard.php?pesan=diedit");
    }
}

// ========== DELETE: HAPUS DATA ==========
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM produk WHERE id=$id");
    header("Location: dashboard.php?pesan=terhapus");
}
?>