<?php
session_start();
require_once(__DIR__ . "/../../class/akun.php");

// Pastikan pengguna sudah login sebelum mengakses halaman ini
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$akunObj = new Akun();
$username = $_SESSION['username'];
$dataUser = $akunObj->getAkunByUsername($username)->fetch_assoc();

// Fitur ganti password ini dikhususkan bagi Dosen & Mahasiswa.
// Jika data tidak ditemukan atau pengguna adalah Admin, lempar kembali ke halaman login.
if (!$dataUser || $dataUser['isadmin'] == 1) {
    echo "<script>alert('Halaman ini hanya untuk Dosen dan Mahasiswa.'); window.location.href='login.php';</script>";
    exit;
}

// Mengarahkan tombol kembali secara dinamis berdasarkan role pengguna yang sedang login
$link_kembali = "login.php"; 
if (!empty($dataUser['nrp_mahasiswa'])) {
    $link_kembali = "../dashboard/homemahasiswa.php"; 
} elseif (!empty($dataUser['npk_dosen'])) {
    $link_kembali = "../dashboard/homedosen.php";     
}

$error = "";
$sukses = "";

// Ambil pesan error/sukses dari session pemrosesan (jika ada), lalu langsung bersihkan
// agar notifikasi hilang saat halaman di-refresh.
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
if (isset($_SESSION['sukses'])) {
    $sukses = $_SESSION['sukses'];
    unset($_SESSION['sukses']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password</title>
    <style>
        /* Base & Layout Styling */
        body {
            margin: 0;
            padding: 0;
            font-family: sans-serif;
            height: 100vh;
            display: flex;
            background: var(--main-bg-color);
            color: var(--primary-text-color);
        }

        /* Split Screen: Visual Area (kiri) */
        .area-gambar {
            flex: 1; 
            background-color: white;
        }

        .area-gambar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Split Screen: Form Area (kanan) */
        .area-form {
            flex: 1; 
            display: flex;
            justify-content: center; 
            align-items: center;    
            padding: 20px;
        }

        .form-wrapper {
            width: 100%;
            max-width: 450px; 
        }

        h2 {
            font-size: 2rem; 
            margin-bottom: 25px;
            color: var(--primary-text-color);
        }

        label {
            font-size: 1rem;
            margin-bottom: 8px;
            display: block;
            font-weight: bold;
        }

        input[type="text"], 
        input[type="password"] {
            width: 100%;
            padding: 14px;     
            font-size: 1.2rem;    
            margin-bottom: 20px;
            box-sizing: border-box;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 14px;     
            font-size: 1rem;
            font-weight: bold;
            background-color: var(--primary-text-color);
            color: var(--main-bg-color);
            border: none;
            margin-top: 10px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        
        button:hover {
            background-color: var(--btn-hover-bg);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: var(--primary-text-color);
            font-weight: bold;
        }

        /* Adaptasi tema secara otomatis (dark / light mode) */
        @media (prefers-color-scheme: dark) {
            :root {
                --main-bg-color: #000000;
                --card-shadow-color: #333333;
                --primary-text-color: #ffffff;
                --secondry-text-color: #cfcfcf;
                --btn-hover-bg: #e0e0e0; 
            }
        }

        @media (prefers-color-scheme: light) {
            :root {
                --main-bg-color: #ffffff;
                --card-shadow-color: #878787;
                --primary-text-color: #111111;
                --secondry-text-color: #333333;
                --btn-hover-bg: #333333; 
            }
        }

        /* tampilan untuk mobile */
        @media screen and (max-width: 768px) {
            .area-gambar {
                display: none; 
            }
            
            .area-form {
                flex: 1;
                padding: 20px;
            }

            .form-wrapper {
                max-width: 100%; 
            }
        }
    </style>
</head>
<body>

    <div class="area-gambar">
        <img src="../../assets/testlogo.jpg" alt="Visual">
    </div>

    <div class="area-form">
        <div class="form-wrapper">
            <h2>Ganti Password</h2>
            
            <?php if (!empty($error)): ?>
                <p style="color: red; margin-bottom: 20px; background: #ffe6e6; padding: 10px; border: 1px solid red;">
                    <?= $error ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($sukses)): ?>
                <p style="color: green; margin-bottom: 20px; background: #e6ffe6; padding: 10px; border: 1px solid green;">
                    <?= $sukses ?>
                </p>
            <?php endif; ?>

            <form action="../../controllers/auth/ganti_password_process.php" method="POST">
                
                <label>Password Lama</label>
                <input type="password" name="password_lama" required placeholder="Masukkan password lama">

                <label>Password Baru</label>
                <input type="password" name="password_baru" required placeholder="Masukkan password baru">
                
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="konfirmasi_password" required placeholder="Ulangi password baru">

                <button type="submit" name="ganti_password">Ganti Password</button>
            </form>

            <a href="<?= $link_kembali; ?>" class="back-link">Kembali ke Home</a>
        </div>
    </div>

</body>
</html>