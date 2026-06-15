<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// koneksi database
$koneksi = new mysqli("localhost", "root", "", "zynoire");

if ($koneksi->connect_error) {
    die("Koneksi database gagal : " . $koneksi->connect_error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="admin/assets/css/bootstrap.css">
</head>

<body>

<nav class="navbar navbar-default">
    <div class="container">
        <ul class="nav navbar-nav">
            <li><a href="index.php">Home</a></li>
            <li class="active"><a href="keranjang.php">Keranjang</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="checkout.php">Checkout</a></li>
        </ul>
    </div>
</nav>

<section class="konten">
<div class="container">

<h1>Keranjang Belanja</h1>
<hr>

<table class="table table-bordered table-striped">

<thead>
<tr>
    <th>No</th>
    <th>Produk</th>
    <th>Harga</th>
    <th>Jumlah</th>
    <th>Subharga</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$nomor = 1;

if (!empty($_SESSION['keranjang'])) {

    foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {

        $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
        $pecah = $ambil->fetch_assoc();

        if (!$pecah) continue;

        $subharga = $pecah['harga_produk'] * $jumlah;
?>

<tr>
    <td><?php echo $nomor; ?></td>

    <td><?php echo htmlspecialchars($pecah['nama_produk']); ?></td>

    <td>Rp. <?php echo number_format($pecah['harga_produk']); ?></td>

    <td><?php echo $jumlah; ?></td>

    <td>Rp. <?php echo number_format($subharga); ?></td>

    <td>
        <a href="hapuskeranjang.php?id=<?php echo $id_produk; ?>" 
           class="btn btn-danger btn-xs">
           Hapus
        </a>
    </td>
</tr>

<?php
        $nomor++;
    }

} else {
?>

<tr>
    <td colspan="6" class="text-center">
        Keranjang belanja kosong
    </td>
</tr>

<?php } ?>

</tbody>
</table>

<a href="index.php" class="btn btn-default">Lanjut Belanja</a>
<a href="checkout.php" class="btn btn-primary">Checkout</a>

</div>
</section>

</body>
</html>