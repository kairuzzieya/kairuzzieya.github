<?php
session_start();

// koneksi database
$koneksi = new mysqli("localhost", "root", "", "zynoire");

// cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal : " . $koneksi->connect_error);
}

// cek keranjang
if (!isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])) {

    echo "<script>alert('Keranjang kosong');</script>";
    echo "<script>location='index.php';</script>";
    exit;
}

// ambil id produk dari session
$id_produk = array_keys($_SESSION['keranjang']);
$id_produk = array_map('intval', $id_produk);
$id_produk_string = implode(',', $id_produk);

// ambil data produk
$ambil = $koneksi->query("
    SELECT * FROM produk
    WHERE id_produk IN ($id_produk_string)
");

// hitung total
$totalbelanja = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>

    <link rel="stylesheet" href="admin/assets/css/bootstrap.css">

    <style>
        body{
            background:#f5f1e8;
            font-family:Georgia, serif;
        }

        .checkout-box{
            background:white;
            padding:30px;
            margin-top:40px;
            border-radius:10px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        h2,h4{
            color:#5a4632;
        }

        .btn-checkout{
            background:#5a4632;
            color:white;
            border:none;
        }

        .btn-checkout:hover{
            background:#3f2f21;
            color:white;
        }
    </style>

</head>

<body>

<div class="container">

    <div class="checkout-box">

        <h2>Checkout</h2>
        <hr>

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>

            <?php $nomor = 1; ?>

            <?php while ($pecah = $ambil->fetch_assoc()) { ?>

            <?php
            $id = $pecah['id_produk'];

            $jumlah = $_SESSION['keranjang'][$id];

            $subtotal = $pecah['harga_produk'] * $jumlah;

            $totalbelanja += $subtotal;
            ?>

            <tr>

                <td><?php echo $nomor; ?></td>

                <td>
                    <?php echo htmlspecialchars($pecah['nama_produk']); ?>
                </td>

                <td>
                    Rp <?php echo number_format($pecah['harga_produk']); ?>
                </td>

                <td>
                    <?php echo $jumlah; ?>
                </td>

                <td>
                    Rp <?php echo number_format($subtotal); ?>
                </td>

            </tr>

            <?php $nomor++; ?>

            <?php } ?>

            </tbody>

            <tfoot>

                <tr>
                    <th colspan="4">Total Belanja</th>

                    <th>
                        Rp <?php echo number_format($totalbelanja); ?>
                    </th>
                </tr>

            </tfoot>

        </table>

        <form method="post">

            <h4>Data Pembeli</h4>

            <div class="form-group">
                <label>Nama</label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Telepon</label>

                <input type="text"
                       name="telepon"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Alamat</label>

                <textarea name="alamat"
                          class="form-control"
                          rows="4"
                          required></textarea>
            </div>

            <button class="btn btn-checkout" name="checkout">
                Checkout Sekarang
            </button>

        </form>

    </div>

</div>

</body>
</html>

<?php

// proses checkout
if (isset($_POST['checkout'])) {

    // ambil data form
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];

    // simpan pelanggan
    $koneksi->query("
        INSERT INTO pelanggan
        (nama_pelanggan, email_pelanggan, telepon_pelanggan, alamat)
        VALUES
        ('$nama','$email','$telepon','$alamat')
    ");

    // ambil id pelanggan terakhir
    $id_pelanggan = $koneksi->insert_id;

    // tanggal pembelian
    $tanggal_pembelian = date("Y-m-d");

    // simpan pembelian
    $koneksi->query("
        INSERT INTO pembelian
        (id_pelanggan, tanggal_pembelian, total_pembelian)
        VALUES
        ('$id_pelanggan','$tanggal_pembelian','$totalbelanja')
    ");

    // ambil id pembelian terakhir
    $id_pembelian = $koneksi->insert_id;

    // ambil produk lagi
    $ambil_produk = $koneksi->query("
        SELECT * FROM produk
        WHERE id_produk IN ($id_produk_string)
    ");

    // simpan detail pembelian
    while ($perproduk = $ambil_produk->fetch_assoc()) {

        $id_produk = $perproduk['id_produk'];

        $jumlah_produk = $_SESSION['keranjang'][$id_produk];

        $koneksi->query("
            INSERT INTO pembelian_produk
            (id_pembelian, id_produk, jumlah)
            VALUES
            ('$id_pembelian','$id_produk','$jumlah_produk')
        ");
    }

    // kosongkan keranjang
    unset($_SESSION['keranjang']);

    // redirect nota
    echo "<script>alert('Checkout berhasil');</script>";
    echo "<script>location='nota.php?id=$id_pembelian';</script>";
}
?>