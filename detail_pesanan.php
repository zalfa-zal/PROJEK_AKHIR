<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user']) || !isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>Akses ditolak</div>";
    exit;
}

$id_pesanan = (int)$_GET['id'];
$id_user = $_SESSION['id_user'];

// Cek akses (admin bisa lihat semua, pelanggan hanya miliknya)
if ($_SESSION['role'] == 'pelanggan') {
    $check = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id = $id_pesanan AND id_user = $id_user");
    if (mysqli_num_rows($check) == 0) {
        echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke pesanan ini</div>";
        exit;
    }
}

// Ambil data pesanan
$pesanan = mysqli_query($koneksi, "SELECT p.*, u.username FROM pesanan p JOIN users u ON p.id_user = u.id WHERE p.id = $id_pesanan");
$ps = mysqli_fetch_assoc($pesanan);

if (!$ps) {
    echo "<div class='alert alert-danger'>Pesanan tidak ditemukan</div>";
    exit;
}

// Ambil detail item pesanan
$details = mysqli_query($koneksi, "
    SELECT dp.*, pr.nama_kue, pr.harga 
    FROM detail_pesanan dp 
    JOIN produk pr ON dp.id_produk = pr.id 
    WHERE dp.id_pesanan = $id_pesanan
");
?>

<div class="mb-3">
    <strong>ID Pesanan:</strong> #TRX-<?= $ps['id'] ?><br>
    <strong>Pelanggan:</strong> <?= $ps['username'] ?><br>
    <strong>Tanggal:</strong> <?= date('d M Y, H:i', strtotime($ps['tanggal_pesan'])) ?><br>
    <strong>Status:</strong>
    <?php
        $dp_status_labels = [
            'pending'      => ['label' => 'Pending',           'icon' => 'bi-clock'],
            'diproses'     => ['label' => 'Sedang Diproses',   'icon' => 'bi-gear'],
            'dikirim'      => ['label' => 'Dikirim',           'icon' => 'bi-truck'],
            'sudah_sampai' => ['label' => 'Sudah Sampai',      'icon' => 'bi-check-circle-fill'],
        ];
        $dpst  = isset($ps['status']) ? $ps['status'] : 'pending';
        $dpinfo = isset($dp_status_labels[$dpst]) ? $dp_status_labels[$dpst] : $dp_status_labels['pending'];
    ?>
    <span class="badge-status badge-status-<?= $dpst ?>"
          style="display:inline-block;padding:0.35rem 0.75rem;border-radius:16px;font-size:0.78rem;font-weight:600;"
          <?php // inline styles because this partial may not have the full CSS loaded ?>
    >
        <i class="bi <?= $dpinfo['icon'] ?> me-1"></i><?= $dpinfo['label'] ?>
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