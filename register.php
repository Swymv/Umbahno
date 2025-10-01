<?php 
require_once('_functions.php');

if (isset($_POST['register'])) {
    $nama       = $_POST['nama'];
    $email      = $_POST['email'];
    $username   = $_POST['username'];
    $password   = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    // Validasi konfirmasi password
    if ($password !== $konfirmasi) {
        echo "<script>alert('Password dan konfirmasi password tidak sama!'); window.location='register.php';</script>";
        exit;
    }

    // Cek apakah username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM master WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah terdaftar!'); window.location='register.php';</script>";
    } else {
        // Enkripsi password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Simpan ke database
        $query = mysqli_query($koneksi, "INSERT INTO master (nama, email, username, password) 
                                         VALUES ('$nama', '$email', '$username', '$password_hash')");
        
        if ($query) {
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Registrasi gagal!'); window.location='register.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registrasi Karyawan</title>
    <link rel="stylesheet" href="<?= url('_assets/css/login.css') ?>">
    <link rel="shortcut icon" href="<?= url('_assets/img/logo/favicon-svg.svg') ?>" type="image/x-icon">
</head>
<style>
    .box-content{
        margin-top: 50px;
        position: relative;
        border-radius: 25px;
        min-height: 600px;
        max-height: 1000px;
        background-color: #ffffff;
        box-shadow: 1px 1px 5px rgba(0,0,0,.05);
    }
</style>
<body>
    <div class="box">
        <div class="box-content">
            <div class="col box__left">
                <div class="logo">
                    <img src="<?= url('_assets/img/logo/logo_umbahno-removebg.png') ?>" alt="">
                </div>
                <div class="box__left-title">
                    <h4>Registrasi Akun Karyawan</h4>
                </div>

                <div class="box__left-form">
                    <form action="" method="post">
                        
                        <div class="box__left-form-group">
                            <div class="input-form">
                                <input type="text" name="nama" placeholder="Nama Karyawan" required autocomplete="off">
                            </div>
                        </div>

                        <div class="box__left-form-group">
                            <div class="input-form">
                                <input type="email" name="email" placeholder="Email" required autocomplete="off">
                            </div>
                        </div>

                        <div class="box__left-form-group">
                            <div class="input-form">
                                <input type="text" name="username" placeholder="Username" required autocomplete="off">
                            </div>
                        </div>

                        <div class="box__left-form-group">
                            <div class="input-form">
                                <input type="password" name="password" placeholder="Password" required autocomplete="off">
                            </div>
                        </div>

                        <div class="box__left-form-group">
                            <div class="input-form">
                                <input type="password" name="konfirmasi" placeholder="Konfirmasi Password" required autocomplete="off">
                            </div>
                        </div>

                        <div class="box__left-form-group">
                            <button type="submit" name="register" class="btn-login mt-1">Daftar</button>
                        </div>

                        <div class="box__left-form-group">
                            <a href="<?= url('login.php'); ?>" class="btn-register mt-1">Kembali ke Login</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col box__right">
                <div class="box__right-content">
                    <div class="text__right">
                        <h1>Admin Laundry</h1>
                    </div>

                    <!-- Variasi gambar -->
                    <img src="<?=url('_assets/img/orang.png')?>" alt="" class="box-img-orang">
                    <img src="<?=url('_assets/img/celana.png')?>" alt="" class="box-img-celana">
                    <img src="<?=url('_assets/img/kaos.png')?>" alt="" class="box-img-kaos">
                    <img src="<?=url('_assets/img/kemeja.png')?>" alt="" class="box-img-kemeja">
                </div>
            </div>
        </div>
    </div>
</body>
</html>
