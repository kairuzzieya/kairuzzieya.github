<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "zynoire");

$id_pembelian = $_GET['id'];

// ambil data pembelian
$ambil = $koneksi->query("
SELECT pembelian.*, pelanggan.*
FROM pembelian
JOIN pelanggan ON pembelian.id_pelanggan = pelanggan.id_pelanggan
WHERE pembelian.id_pembelian='$id_pembelian'
");

$detail = $ambil->fetch_assoc();

// ambil produk
$produk = $koneksi->query("
SELECT pembelian_produk.*, produk.nama_produk
FROM pembelian_produk
JOIN produk ON pembelian_produk.id_produk = produk.id_produk
WHERE id_pembelian='$id_pembelian'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nota Pembelian</title>
    <link rel="stylesheet" href="admin/assets/css/bootstrap.css">
</head>
<body>

<div class="container">

    <h2>Nota Pembelian</h2>
    <hr>

    <h4>Data Pelanggan</h4>
    <p>
        Nama: <?= $detail['nama_pelanggan']; ?><br>
        Email: <?= $detail['email']; ?><br>
        Telepon: <?= $detail['telepon']; ?><br>
        Alamat: <?= $detail['alamat']; ?>
    </p>

    <h4>Detail Produk</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
        <?php while ($row = $produk->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['nama_produk']; ?></td>
                <td>Rp <?= number_format((float)($row['harga'] ?? 0), 0, ',', '.'); ?></td>
                <td><?= $row['jumlah']; ?></td>
                
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <h3>
        Total: Rp <?= number_format($detail['total_pembelian'],0,',','.'); ?>
    </h3>

    <a href="index.php" class="btn btn-primary">Kembali Belanja</a>

</div>

</body>
</html>