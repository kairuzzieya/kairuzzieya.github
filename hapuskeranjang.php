<?php
session_start();

$id_produk = $_GET['id'];

// hapus produk dari keranjang
unset($_SESSION['keranjang'][$id_produk]);

// jika keranjang kosong setelah dihapus
if (empty($_SESSION['keranjang'])) {

    echo "<script>alert('Keranjang kosong, silakan belanja dulu');</script>";
    echo "<script>location='index.php';</script>";

} else {

    echo "<script>alert('Produk berhasil dihapus');</script>";
    echo "<script>location='keranjang.php';</script>";
}
?>