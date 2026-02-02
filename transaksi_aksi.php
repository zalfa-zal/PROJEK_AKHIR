<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    die("Akses ditolak!");
}

// ========== CREATE: BUAT PESANAN BARU ==========
if (isset($_POST['buat_pesanan'])) {
    $id_user = $_SESSION['id_user'];
    $produk_ids = $_POST['produk'];
    $jumlahs = $_POST['jumlah'];
    
    // Validasi input
    if (empty($produk_ids) || empty($jumlahs)) {
        header("Location: dashboard.php?pesan=error_kosong");
        exit;
    }
    
    // Mulai transaksi database
    mysqli_begin_transaction($koneksi);
    
    try {
        // Hitung total bayar
        $total_bayar = 0;
        $items = [];
        
        for ($i = 0; $i < count($produk_ids); $i++) {
            $id_produk = mysqli_real_escape_string($koneksi, $produk_ids[$i]);
            $jumlah = (int)$jumlahs[$i];
            
            // Ambil data produk
            $produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $id_produk");
            $p = mysqli_fetch_assoc($produk);
            
            if (!$p) {
                throw new Exception("Produk tidak ditemukan");
            }
            
            // Cek stok
            if ($p['stok'] < $jumlah) {
                throw new Exception("Stok {$p['nama_kue']} tidak mencukupi");
            }
            
            $subtotal = $p['harga'] * $jumlah;
            $total_bayar += $subtotal;
            
            $items[] = [
                'id_produk' => $id_produk,
                'jumlah' => $jumlah,
                'harga' => $p['harga']
            ];
        }
        
        // Insert ke tabel pesanan (header)
        $sql_pesanan = "INSERT INTO pesanan (id_user, total_bayar, tanggal_pesan) VALUES ($id_user, $total_bayar, NOW())";
        if (!mysqli_query($koneksi, $sql_pesanan)) {
            throw new Exception("Gagal menyimpan pesanan");
        }
        
        $id_pesanan = mysqli_insert_id($koneksi);
        
        // Insert ke tabel detail_pesanan & update stok
        foreach ($items as $item) {
            // Insert detail
            $sql_detail = "INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah) VALUES ($id_pesanan, {$item['id_produk']}, {$item['jumlah']})";
            if (!mysqli_query($koneksi, $sql_detail)) {
                throw new Exception("Gagal menyimpan detail pesanan");
            }
            
            // Update stok produk
            $sql_update_stok = "UPDATE produk SET stok = stok - {$item['jumlah']} WHERE id = {$item['id_produk']}";
            if (!mysqli_query($koneksi, $sql_update_stok)) {
                throw new Exception("Gagal update stok");
            }
        }
        
        // Commit transaksi
        mysqli_commit($koneksi);
        header("Location: dashboard.php?pesan=pesanan_berhasil");
        
    } catch (Exception $e) {
        // Rollback jika ada error
        mysqli_rollback($koneksi);
        header("Location: dashboard.php?pesan=error&msg=" . urlencode($e->getMessage()));
    }
}

// ========== UPDATE: EDIT PESANAN ==========
if (isset($_POST['edit_pesanan'])) {
    $id_pesanan = (int)$_POST['id_pesanan'];
    $id_user = $_SESSION['id_user'];
    
    // Cek apakah pesanan milik user ini
    $check = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id = $id_pesanan AND id_user = $id_user");
    
    if (mysqli_num_rows($check) == 0) {
        header("Location: dashboard.php?pesan=tidak_berhak");
        exit;
    }
    
    $produk_ids = $_POST['produk_edit'];
    $jumlahs = $_POST['jumlah_edit'];
    
    // Mulai transaksi
    mysqli_begin_transaction($koneksi);
    
    try {
        // Kembalikan stok produk lama dulu
        $old_details = mysqli_query($koneksi, "SELECT * FROM detail_pesanan WHERE id_pesanan = $id_pesanan");
        while ($old = mysqli_fetch_assoc($old_details)) {
            mysqli_query($koneksi, "UPDATE produk SET stok = stok + {$old['jumlah']} WHERE id = {$old['id_produk']}");
        }
        
        // Hapus detail lama
        mysqli_query($koneksi, "DELETE FROM detail_pesanan WHERE id_pesanan = $id_pesanan");
        
        // Hitung total baru & insert detail baru
        $total_bayar = 0;
        
        for ($i = 0; $i < count($produk_ids); $i++) {
            $id_produk = mysqli_real_escape_string($koneksi, $produk_ids[$i]);
            $jumlah = (int)$jumlahs[$i];
            
            // Ambil data produk
            $produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $id_produk");
            $p = mysqli_fetch_assoc($produk);
            
            if (!$p) {
                throw new Exception("Produk tidak ditemukan");
            }
            
            // Cek stok
            if ($p['stok'] < $jumlah) {
                throw new Exception("Stok {$p['nama_kue']} tidak mencukupi");
            }
            
            $subtotal = $p['harga'] * $jumlah;
            $total_bayar += $subtotal;
            
            // Insert detail baru
            $sql_detail = "INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah) VALUES ($id_pesanan, $id_produk, $jumlah)";
            if (!mysqli_query($koneksi, $sql_detail)) {
                throw new Exception("Gagal menyimpan detail pesanan");
            }
            
            // Update stok produk (kurangi)
            $sql_update_stok = "UPDATE produk SET stok = stok - $jumlah WHERE id = $id_produk";
            if (!mysqli_query($koneksi, $sql_update_stok)) {
                throw new Exception("Gagal update stok");
            }
        }
        
        // Update total bayar di header pesanan
        $sql_update_pesanan = "UPDATE pesanan SET total_bayar = $total_bayar WHERE id = $id_pesanan";
        if (!mysqli_query($koneksi, $sql_update_pesanan)) {
            throw new Exception("Gagal update total pesanan");
        }
        
        // Commit transaksi
        mysqli_commit($koneksi);
        header("Location: dashboard.php?pesan=pesanan_diupdate");
        
    } catch (Exception $e) {
        // Rollback jika ada error
        mysqli_rollback($koneksi);
        header("Location: dashboard.php?pesan=error&msg=" . urlencode($e->getMessage()));
    }
}

// ========== UPDATE STATUS: UBAH STATUS PESANAN (ADMIN) ==========
if (isset($_POST['ubah_status'])) {
    if ($_SESSION['role'] != 'admin') {
        header("Location: dashboard.php?pesan=tidak_berhak");
        exit;
    }

    $id_pesanan   = (int)$_POST['id_pesanan'];
    $status_baru  = mysqli_real_escape_string($koneksi, $_POST['status']);

    // Whitelist status yang diizinkan
    $status_valid = ['pending', 'diproses', 'dikirim', 'sudah_sampai'];
    if (!in_array($status_baru, $status_valid)) {
        header("Location: dashboard.php?pesan=error&msg=" . urlencode("Status tidak valid"));
        exit;
    }

    // Cek pesanan ada atau tidak
    $cek = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id = $id_pesanan");
    if (mysqli_num_rows($cek) == 0) {
        header("Location: dashboard.php?pesan=error&msg=" . urlencode("Pesanan tidak ditemukan"));
        exit;
    }

    $sql = "UPDATE pesanan SET status = '$status_baru' WHERE id = $id_pesanan";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: dashboard.php?pesan=status_diupdate&status=$status_baru");
    } else {
        header("Location: dashboard.php?pesan=error&msg=" . urlencode("Gagal update status"));
    }
    exit;
}

// ========== DELETE: BATALKAN PESANAN ==========
if (isset($_GET['hapus'])) {
    $id_pesanan = (int)$_GET['hapus'];
    $id_user = $_SESSION['id_user'];
    
    // Cek apakah pesanan milik user ini
    $check = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id = $id_pesanan AND id_user = $id_user");
    
    if (mysqli_num_rows($check) == 0) {
        header("Location: dashboard.php?pesan=tidak_berhak");
        exit;
    }
    
    // Mulai transaksi
    mysqli_begin_transaction($koneksi);
    
    try {
        // Ambil detail pesanan untuk kembalikan stok
        $details = mysqli_query($koneksi, "SELECT * FROM detail_pesanan WHERE id_pesanan = $id_pesanan");
        
        while ($detail = mysqli_fetch_assoc($details)) {
            // Kembalikan stok
            $sql_restore = "UPDATE produk SET stok = stok + {$detail['jumlah']} WHERE id = {$detail['id_produk']}";
            if (!mysqli_query($koneksi, $sql_restore)) {
                throw new Exception("Gagal mengembalikan stok");
            }
        }
        
        // Hapus detail pesanan
        mysqli_query($koneksi, "DELETE FROM detail_pesanan WHERE id_pesanan = $id_pesanan");
        
        // Hapus pesanan
        mysqli_query($koneksi, "DELETE FROM pesanan WHERE id = $id_pesanan");
        
        // Commit
        mysqli_commit($koneksi);
        header("Location: dashboard.php?pesan=pesanan_dibatalkan");
        
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        header("Location: dashboard.php?pesan=error&msg=" . urlencode($e->getMessage()));
    }
}
?>