<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="admin/assets/css/bootstrap.css">
</head>
<body>

<div class="container">

    <div class="row">

        <div class="col-md-4 col-md-offset-4">

            <h2>Login Pelanggan</h2>
            <hr>

            <form method="post">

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

                <button class="btn btn-primary"
                        name="login">

                    Login

                </button>

            </form>

            <?php

            if (isset($_POST["login"])) {

                // simpan data ke session
                $_SESSION["pelanggan"] = array(
                    "id_pelanggan" => 1,
                    "nama_pelanggan" => $_POST["nama"],
                    "email_pelanggan" => $_POST["email"],
                    "telepon_pelanggan" => $_POST["telepon"]
                );

                echo "<script>alert('Login berhasil');</script>";

                echo "<script>location='checkout.php';</script>";
            }

            ?>

        </div>

    </div>

</div>

</body>
</html>