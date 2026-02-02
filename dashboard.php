<?php
session_start();
if (!isset($_SESSION['user'])) { //cek user sudah login belum
    header("Location: index.php"); //jika belum, redirect ke halaman login
    exit; 
}
include 'koneksi.php';

// Ambil ID user dari session
$id_user_session = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 0;

// Ambil data produk (Master 1)
$produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0");

// Ambil data pesanan sesuai role
if ($_SESSION['role'] == 'admin') {
    // Admin lihat semua pesanan
    $pesanan = mysqli_query($koneksi, "SELECT p.*, u.username FROM pesanan p JOIN users u ON p.id_user = u.id ORDER BY p.id DESC");
} else {
    // Pelanggan hanya lihat pesanannya sendiri
    $pesanan = mysqli_query($koneksi, "SELECT p.*, u.username FROM pesanan p JOIN users u ON p.id_user = u.id WHERE p.id_user = $id_user_session ORDER BY p.id DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Toko Kue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-yellow: #FACE68;
            --secondary-yellow: #F5B840;
            --bg-light: #F8F5F0;
        }
        
        body { 
            background: linear-gradient(135deg, #F8F5F0 0%, #E8E5E0 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        
        .navbar-custom {
            background: linear-gradient(135deg, #2C3E50 0%, #34495E 100%);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-yellow) !important;
        }
        
        .badge-role {
            background: linear-gradient(135deg, var(--primary-yellow) 0%, var(--secondary-yellow) 100%);
            color: #fff;
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
        }
        
        .btn-logout { 
            background: linear-gradient(135deg, #E74C3C 0%, #C0392B 100%); 
            border: none; 
            padding: 8px 20px; 
            border-radius: 8px; 
            color: white; 
        }
        .btn-logout:hover { 
            transform: translateY(-2px); 
            color: white; 
        }
        .card { 
            border: none; 
            border-radius: 15px; 
            box-shadow: 0 8px 25px rgba(0,0,0,0.1); 
            transition: all 0.3s; 
        }
        .card:hover { 
            box-shadow: 0 12px 35px rgba(0,0,0,0.15); 
            transform: translateY(-5px); 
        }
        .card-header { 
            background: linear-gradient(135deg, var(--primary-yellow) 0%, var(--secondary-yellow) 100%); 
            color: #fff; font-weight: 700; padding: 1.2rem 1.5rem; 
            border: none; 
        }
        .card-header.bg-success { 
            background: linear-gradient(135deg, #27AE60 0%, #229954 100%) !important; 
        }
        
        .table thead th { 
            background: var(--bg-light); 
            font-weight: 600; 
            color: #555; 
            padding: 1rem; 
        }
        .table tbody tr:hover { 
            background: #FFFCF7; 
            transform: scale(1.01); 
        }
        
        .badge { 
            padding: 0.5rem 1rem; 
            border-radius: 8px; 
            font-weight: 600; 
        }
        
        .btn { 
            border-radius: 8px; 
            font-weight: 600; 
            transition: all 0.3s; 
            border: none; 
        }
        .btn-warning { 
            background: linear-gradient(135deg, var(--primary-yellow) 0%, var(--secondary-yellow) 100%); color: #fff; 
        }
        .btn-warning:hover { 
            transform: translateY(-2px); 
            color: #fff; 
        }
        .btn-light { 
            background: white; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
        }
        .btn-outline-danger:hover { 
            background: 
            linear-gradient(135deg, #E74C3C 0%, #C0392B 100%); color: white; 
        }
        .btn-outline-primary { 
            border: 2px solid var(--primary-yellow); 
            color: var(--secondary-yellow); 
        }
        .btn-outline-primary:hover { 
            background: linear-gradient(135deg, var(--primary-yellow) 0%, var(--secondary-yellow) 100%); color: white; 
            border-color: var(--primary-yellow); }
        
        .modal-content { 
            border: none; 
            border-radius: 15px; 
        }
        .modal-header { 
            background: linear-gradient(135deg, var(--primary-yellow) 0%, var(--secondary-yellow) 100%); color: white; 
        }
        .form-control, .form-select { 
            border: 2px solid #E8E5E0; 
            border-radius: 10px; 
            padding: 0.7rem 1rem; 
        }
        .form-control:focus, .form-select:focus { 
            border-color: var(--primary-yellow); box-shadow: 0 0 0 0.2rem rgba(250, 206, 104, 0.25); 
        }
        .alert { 
            border: none; 
            border-radius: 12px; 
            animation: slideInDown 0.5s; 
        }
        @keyframes slideInDown { 
            from { 
                opacity: 0;
                transform: translateY(-20px);
            } to { 
                opacity: 1; transform: translateY(0); 
            } 
        }

        /* ===== Status Badge ===== */
        .badge-status {
            display: inline-block;
            padding: 0.45rem 0.85rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-status-pending {
            background: #FFF3CD; color: #856404; border: 1px solid #FFEEBA;
        }
        .badge-status-diproses {
            background: #CCE5FF; color: #004085; border: 1px solid #B8DAFF;
        }
        .badge-status-dikirim {
            background: #E2D9F3; color: #6F42C1; border: 1px solid #D5C1E8;
        }
        .badge-status-sudah_sampai {
            background: #D4EDDA; color: #155724; border: 1px solid #C3E6CB;
        }

        /* ===== Admin: Status Dropdown + Button ===== */
        .status-select {
            border: 2px solid #E8E5E0;
            border-radius: 8px;
            padding: 0.35rem 0.6rem;
            font-size: 0.82rem;
            font-weight: 600;
            background-color: #fff;
            cursor: pointer;
            transition: border-color 0.3s;
            max-width: 160px;
        }
        .status-select:focus {
            border-color: var(--primary-yellow);
            box-shadow: 0 0 0 0.15rem rgba(250, 206, 104, 0.3);
            outline: none;
        }
        .btn-update-status {
            background: linear-gradient(135deg, var(--primary-yellow) 0%, var(--secondary-yellow) 100%);
            border: none; color: #fff;
            border-radius: 8px;
            padding: 0.35rem 0.7rem;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-update-status:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(250, 206, 104, 0.45);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-custom navbar-dark mb-4">
        <div class="container">
            <span class="navbar-brand animate__animated animate__fadeInLeft">
                <i class="bi bi-shop me-2"></i>Gembul Roti
            </span>
            <div class="d-flex align-items-center">
                <span class="navbar-text me-3 text-white d-none d-md-inline">
                    <i class="bi bi-person-circle me-2"></i>Halo, <strong><?= $_SESSION['user'] ?></strong> 
                    <span class="badge-role ms-2"><?= ucfirst($_SESSION['role']) ?></span>
                </span>
                <a href="logout.php" class="btn btn-logout btn-sm">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container animate__animated animate__fadeInUp">
        <?php if(isset($_GET['pesan'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?php 
                    if($_GET['pesan'] == 'berhasil') echo 'Data produk berhasil ditambahkan!';
                    elseif($_GET['pesan'] == 'diedit') echo 'Data produk berhasil diperbarui!';
                    elseif($_GET['pesan'] == 'terhapus') echo 'Data produk berhasil dihapus!';
                    elseif($_GET['pesan'] == 'pesanan_berhasil') echo 'Pesanan berhasil dibuat!';
                    elseif($_GET['pesan'] == 'pesanan_diupdate') echo 'Pesanan berhasil diperbarui!';
                    elseif($_GET['pesan'] == 'pesanan_dibatalkan') echo 'Pesanan berhasil dibatalkan!';
                    elseif($_GET['pesan'] == 'status_diupdate') {
                        $label_status = [
                            'pending'      => 'Pending',
                            'diproses'     => 'Sedang Diproses',
                            'dikirim'      => 'Sudah Dikirim',
                            'sudah_sampai' => 'Sudah Sampai'
                        ];
                        $s = isset($_GET['status']) ? $_GET['status'] : '';
                        echo 'Status pesanan berhasil diubah ke <strong>' . ($label_status[$s] ?? $s) . '</strong>!';
                    }
                    elseif($_GET['pesan'] == 'tidak_berhak') echo 'Anda tidak berhak mengakses pesanan ini!';
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['pesan']) && ($_GET['pesan'] == 'error' || $_GET['pesan'] == 'tidak_berhak')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?php
                    if($_GET['pesan'] == 'tidak_berhak') echo 'Anda tidak berhak mengakses pesanan ini!';
                    elseif(isset($_GET['msg'])) echo urldecode($_GET['msg']);
                    else echo 'Terjadi kesalahan.';
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
            
            <div class="col-md-12 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Master Data Produk</h5>
                        <div>
                            <?php if($_SESSION['role'] == 'pelanggan'): ?>
                                <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#modalPesan">
                                    <i class="bi bi-cart-plus me-2"></i>Buat Pesanan
                                </button>
                            <?php endif; ?>
                            <?php if($_SESSION['role'] == 'admin'): ?>
                                <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#modalTambah">
                                    <i class="bi bi-plus-circle me-2"></i>Tambah Kue
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="table-responsive p-3">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th><i class="bi bi-hash me-2"></i>No</th>
                                    <th><i class="bi bi-cake2 me-2"></i>Nama Kue</th>
                                    <th><i class="bi bi-currency-dollar me-2"></i>Harga</th>
                                    <th><i class="bi bi-boxes me-2"></i>Stok</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // Reset pointer untuk produk
                                mysqli_data_seek($produk, 0);
                                $nomor = 1; // Nomor urut virtual
                                while($p = mysqli_fetch_assoc($produk)): 
                                ?>
                                <tr>
                                    <td><strong><?= $nomor++ ?></strong></td>
                                    <td><strong><?= $p['nama_kue'] ?></strong></td>
                                    <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                                    <td><span class="badge bg-secondary"><?= $p['stok'] ?> pcs</span></td>
                                    <td class="text-center">
                                        <?php if($_SESSION['role'] == 'admin'): ?>
                                        <button class="btn btn-outline-primary btn-sm me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $p['id'] ?>">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>
                                        <a href="produk_aksi.php?hapus=<?= $p['id'] ?>" 
                                           class="btn btn-outline-danger btn-sm" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus kue ini?')">
                                           <i class="bi bi-trash"></i> Hapus
                                        </a>
                                        <?php else: ?>
                                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalDetailProduk<?= $p['id'] ?>">
                                            <i class="bi bi-eye"></i> Lihat Detail
                                        </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-receipt me-2"></i>
                            <?= $_SESSION['role'] == 'admin' ? 'Data Transaksi Pesanan (Semua)' : 'Riwayat Pesanan Saya' ?>
                        </h5>
                    </div>
                    <div class="table-responsive p-3">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th><i class="bi bi-hash me-2"></i>ID Pesanan</th>
                                    <?php if($_SESSION['role'] == 'admin'): ?>
                                        <th><i class="bi bi-person me-2"></i>Nama Pelanggan</th>
                                    <?php endif; ?>
                                    <th><i class="bi bi-calendar me-2"></i>Tanggal Transaksi</th>
                                    <th><i class="bi bi-cash me-2"></i>Total Bayar</th>
                                    <th><i class="bi bi-arrow-repeat me-2"></i>Status</th>
                                    <th><i class="bi bi-info-circle me-2"></i>Detail</th>
                                    <?php if($_SESSION['role'] == 'pelanggan'): ?>
                                        <th>Aksi</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($pesanan) == 0): ?>
                                    <tr><td colspan="<?= $_SESSION['role'] == 'admin' ? 6 : 6 ?>" class="text-center text-muted">
                                        <?= $_SESSION['role'] == 'admin' ? 'Belum ada transaksi terekam.' : 'Anda belum memiliki pesanan.' ?>
                                    </td></tr>
                                <?php endif; ?>
                                <?php while($ps = mysqli_fetch_assoc($pesanan)): ?>
                                <tr>
                                    <td><strong>#TRX-<?= $ps['id'] ?></strong></td>
                                    <?php if($_SESSION['role'] == 'admin'): ?>
                                        <td><?= $ps['username'] ?></td>
                                    <?php endif; ?>
                                    <td><?= date('d M Y, H:i', strtotime($ps['tanggal_pesan'])) ?></td>
                                    <td><strong>Rp <?= number_format($ps['total_bayar'], 0, ',', '.') ?></strong></td>
                                    <td>
                                        <?php
                                            $status_labels = [
                                                'pending'      => ['label' => 'Pending',           'icon' => 'bi-clock'],
                                                'diproses'     => ['label' => 'Sedang Diproses',   'icon' => 'bi-gear'],
                                                'dikirim'      => ['label' => 'Dikirim',           'icon' => 'bi-truck'],
                                                'sudah_sampai' => ['label' => 'Sudah Sampai',      'icon' => 'bi-check-circle-fill'],
                                            ];
                                            $st = isset($ps['status']) ? $ps['status'] : 'pending';
                                            $info = isset($status_labels[$st]) ? $status_labels[$st] : $status_labels['pending'];
                                        ?>
                                        <?php if($_SESSION['role'] == 'admin'): ?>
                                            <!-- Admin: dropdown + tombol update -->
                                            <form action="transaksi_aksi.php" method="POST" class="d-flex align-items-center gap-1" style="flex-wrap:nowrap;">
                                                <input type="hidden" name="id_pesanan" value="<?= $ps['id'] ?>">
                                                <select name="status" class="form-select status-select">
                                                    <option value="pending"      <?= $st == 'pending'      ? 'selected' : '' ?>>⏳ Pending</option>
                                                    <option value="diproses"     <?= $st == 'diproses'     ? 'selected' : '' ?>>⚙️ Sedang Diproses</option>
                                                    <option value="dikirim"      <?= $st == 'dikirim'      ? 'selected' : '' ?>>🚚 Dikirim</option>
                                                    <option value="sudah_sampai" <?= $st == 'sudah_sampai' ? 'selected' : '' ?>>✅ Sudah Sampai</option>
                                                </select>
                                                <button type="submit" name="ubah_status" class="btn btn-update-status" title="Simpan Status">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <!-- Pelanggan: badge read-only -->
                                            <span class="badge-status badge-status-<?= $st ?>">
                                                <i class="bi <?= $info['icon'] ?> me-1"></i><?= $info['label'] ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $ps['id'] ?>">
                                            👁 Lihat Detail
                                        </button>
                                    </td>
                                    <?php if($_SESSION['role'] == 'pelanggan'): ?>
                                        <td>
                                            <?php $cancel_st = isset($ps['status']) ? $ps['status'] : 'pending'; ?>
                                            <?php if($cancel_st == 'dikirim' || $cancel_st == 'sudah_sampai'): ?>
                                                <span class="btn btn-secondary btn-sm disabled" title="Tidak bisa dibatalkan">
                                                    🚫 Tidak Bisa Dibatalkan
                                                </span>
                                            <?php else: ?>
                                                <a href="transaksi_aksi.php?hapus=<?= $ps['id'] ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                                   ❌ Batalkan
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Tambah Produk (Admin) -->
    <div class="modal fade animate__animated animate__zoomIn" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <form action="produk_aksi.php" method="POST" class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Form Tambah Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-cake2 me-2"></i>Nama Kue</label>
                        <input type="text" name="nama_kue" class="form-control" placeholder="Contoh: Brownies" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-currency-dollar me-2"></i>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" placeholder="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-boxes me-2"></i>Stok Awal</label>
                        <input type="number" name="stok" class="form-control" placeholder="0" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Simpan ke Database
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Produk (Admin) - Generated for each product -->
    <?php 
    mysqli_data_seek($produk, 0);
    while($p = mysqli_fetch_assoc($produk)): 
    ?>
    <div class="modal fade" id="modalEdit<?= $p['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <form action="produk_aksi.php" method="POST" class="modal-content">
                <div class="modal-header" style="background: #F5B840;">
                    <h5 class="modal-title text-white"><i class="bi bi-pencil-square me-2"></i>Edit Produk: <?= $p['nama_kue'] ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-cake2 me-2"></i>Nama Kue</label>
                        <input type="text" name="nama_kue" class="form-control" value="<?= $p['nama_kue'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-currency-dollar me-2"></i>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?= $p['harga'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-boxes me-2"></i>Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $p['stok'] ?>" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php endwhile; ?>

    <!-- Modal Detail Produk (Pelanggan) - Generated for each product -->
    <?php 
    mysqli_data_seek($produk, 0);
    while($p = mysqli_fetch_assoc($produk)): 
    ?>
    <div class="modal fade" id="modalDetailProduk<?= $p['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="bi bi-info-circle me-2"></i>Detail Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="bi bi-cake2" style="font-size: 4rem; color: var(--primary-yellow);"></i>
                    </div>
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%"><i class="bi bi-cake2 me-2"></i>Nama Kue:</th>
                            <td><strong><?= $p['nama_kue'] ?></strong></td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-currency-dollar me-2"></i>Harga:</th>
                            <td><strong class="text-success">Rp <?= number_format($p['harga'], 0, ',', '.') ?></strong></td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-boxes me-2"></i>Stok Tersedia:</th>
                            <td>
                                <span class="badge <?= $p['stok'] > 5 ? 'bg-success' : 'bg-warning' ?>">
                                    <?= $p['stok'] ?> pcs
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-check-circle me-2"></i>Status:</th>
                            <td>
                                <?php if($p['stok'] > 0): ?>
                                    <span class="badge bg-success">Tersedia</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Stok Habis</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <?php if($p['stok'] > 0): ?>
                    <button type="button" class="btn btn-warning" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#modalPesan">
                        <i class="bi bi-cart-plus me-2"></i>Buat Pesanan
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>

    <!-- Modal Buat Pesanan (Pelanggan) -->
    <div class="modal fade" id="modalPesan" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form action="transaksi_aksi.php" method="POST" class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">🛒 Buat Pesanan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="itemPesanan">
                        <div class="row mb-3 item-row">
                            <div class="col-md-6">
                                <label class="form-label">Pilih Kue</label>
                                <select name="produk[]" class="form-select produk-select" required onchange="updateHarga(this)">
                                    <option value="">-- Pilih Kue --</option>
                                    <?php 
                                    mysqli_data_seek($produk, 0);
                                    while($p = mysqli_fetch_assoc($produk)): 
                                    ?>
                                        <option value="<?= $p['id'] ?>" data-harga="<?= $p['harga'] ?>" data-stok="<?= $p['stok'] ?>">
                                            <?= $p['nama_kue'] ?> - Rp <?= number_format($p['harga'], 0, ',', '.') ?> (Stok: <?= $p['stok'] ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="jumlah[]" class="form-control jumlah-input" min="1" value="1" required onchange="hitungTotal()">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="button" class="btn btn-danger w-100" onclick="hapusItem(this)">🗑</button>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="btn btn-success btn-sm mb-3" onclick="tambahItem()">➕ Tambah Item</button>
                    
                    <hr>
                    <div class="alert alert-info">
                        <strong>Total Pembayaran: <span id="totalBayar">Rp 0</span></strong>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="buat_pesanan" class="btn btn-warning">💳 Buat Pesanan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Detail Pesanan-->
    <?php 
    mysqli_data_seek($pesanan, 0);
    while($ps = mysqli_fetch_assoc($pesanan)): 
        $id_pesanan = $ps['id'];
        $details = mysqli_query($koneksi, "
            SELECT dp.*, pr.nama_kue, pr.harga 
            FROM detail_pesanan dp 
            JOIN produk pr ON dp.id_produk = pr.id 
            WHERE dp.id_pesanan = $id_pesanan
        ");
    ?>
    <div class="modal fade" id="modalDetail<?= $id_pesanan ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">📋 Detail Pesanan #TRX-<?= $id_pesanan ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <strong>ID Pesanan:</strong> #TRX-<?= $ps['id'] ?><br>
                        <strong>Pelanggan:</strong> <?= $ps['username'] ?><br>
                        <strong>Tanggal:</strong> <?= date('d M Y, H:i', strtotime($ps['tanggal_pesan'])) ?><br>
                        <strong>Status:</strong>
                        <?php
                            $modal_status_labels = [
                                'pending'      => ['label' => 'Pending',           'icon' => 'bi-clock'],
                                'diproses'     => ['label' => 'Sedang Diproses',   'icon' => 'bi-gear'],
                                'dikirim'      => ['label' => 'Dikirim',           'icon' => 'bi-truck'],
                                'sudah_sampai' => ['label' => 'Sudah Sampai',      'icon' => 'bi-check-circle-fill'],
                            ];
                            $mst = isset($ps['status']) ? $ps['status'] : 'pending';
                            $minfo = isset($modal_status_labels[$mst]) ? $modal_status_labels[$mst] : $modal_status_labels['pending'];
                        ?>
                        <span class="badge-status badge-status-<?= $mst ?>">
                            <i class="bi <?= $minfo['icon'] ?> me-1"></i><?= $minfo['label'] ?>
                        </span>
                    </div>

                    <hr>

                    <h6>Detail Produk:</h6>
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Kue</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($d = mysqli_fetch_assoc($details)): ?>
                            <tr>
                                <td><?= $d['nama_kue'] ?></td>
                                <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                                <td><?= $d['jumlah'] ?> pcs</td>
                                <td>Rp <?= number_format($d['harga'] * $d['jumlah'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-success">
                                <td colspan="3" class="text-end"><strong>TOTAL BAYAR:</strong></td>
                                <td><strong>Rp <?= number_format($ps['total_bayar'], 0, ',', '.') ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let itemCount = 1;
        
        function tambahItem() {
            itemCount++;
            const itemPesanan = document.getElementById('itemPesanan');
            const newRow = document.querySelector('.item-row').cloneNode(true);
            
            // Reset nilai
            newRow.querySelector('select').value = '';
            newRow.querySelector('input').value = 1;
            
            itemPesanan.appendChild(newRow);
            hitungTotal();
        }
        
        function hapusItem(btn) {
            const rows = document.querySelectorAll('.item-row');
            if (rows.length > 1) { //ambil semua baris item
                btn.closest('.item-row') //cari parent terdekat dengan class item row
                .remove();  //hapus elemen dari DOM
                hitungTotal();
            } else {
                alert('Minimal harus ada 1 item pesanan!');
            }
        }
        
        function updateHarga(select) {
            hitungTotal();
        }
        
        function hitungTotal() {
            let total = 0;
            const rows = document.querySelectorAll('.item-row');
            
            rows.forEach(row => {
                const select = row.querySelector('select');
                const jumlah = parseInt(row.querySelector('input').value) || 0;
                const selectedOption = select.options[select.selectedIndex];
                
                if (selectedOption && selectedOption.value) {
                    const harga = parseInt(selectedOption.dataset.harga) || 0;
                    const stok = parseInt(selectedOption.dataset.stok) || 0;
                    
                    // Validasi stok
                    if (jumlah > stok) {
                        alert(`Stok tidak cukup! Stok tersedia: ${stok}`);
                        row.querySelector('input').value = stok;
                        return;
                    }
                    
                    total += harga * jumlah;
                }
            });
            
            document.getElementById('totalBayar').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    </script>
</body>
</html>