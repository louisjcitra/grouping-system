<?php
session_start();
require_once('class/akun.php');
$akunObj = new Akun(); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    
    <style>
        * {
            box-sizing: border-box;
        }

        /* Definisi Variabel Warna (default: light mode) */
        :root {
            --main-bg-color: #ffffff;
            --container-bg: #ffffff;
            --border-color: lightgray;
            --primary-text-color: #000000; 
            --secondry-text-color: #333333;
            --btn-bg: black;
            --btn-hover-bg: #333333;
            --btn-text: white;
        }

        /* Adaptasi tema secara otomatis (Dark/Light Mode) */
        @media (prefers-color-scheme: dark) {
            :root {
                --main-bg-color: #000000;
                --container-bg: #000000;
                --border-color: #333333;
                --primary-text-color: #ffffff;
                --secondry-text-color: #cfcfcf;
                --btn-bg: white;
                --btn-hover-bg: #e0e0e0;
                --btn-text: black;
            }
        }

        @media (prefers-color-scheme: light) {
            :root {
                --main-bg-color: #ffffff;
                --border-color: lightgray;
                --primary-text-color: #000000;
                --secondry-text-color: #333333;
            }
        }

        body {
            font-family: sans-serif;
            margin: 0; 
            padding: 20px;
            background-color: var(--main-bg-color);
            color: var(--primary-text-color); 
        }

        /* Flexbox untuk membagi area menjadi dua sisi (kiri-kanan) */
        .container {
            display: flex;       
            flex-direction: row;
            max-width: 1000px;
            margin: 0 auto; /* Memusatkan kontainer di tengah layar */
            border: 1px solid var(--border-color);
            background-color: var(--container-bg); 
        }

        /* Komponen Visual (Kiri) */
        .bagian-gambar {
            width: 60%;
        }

        .bagian-gambar img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Menghindari perubahan rasio gambar */
            display: block;    
        }

        /* Komponen Navigasi/Menu (kanan) */
        .bagian-menu {
            width: 40%; 
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: var(--primary-text-color); 
        }
        
        /* Tipografi Menu */
        .bagian-menu p {
            color: var(--secondry-text-color);
        }

        .bagian-menu h3, .bagian-menu b {
            color: var(--primary-text-color);
        }

        /* Komponen Tombol (UI) */
        .btn {
            display: block;
            padding: 10px;
            background-color: var(--btn-bg);
            color: var(--btn-text);
            text-decoration: none;
            text-align: center;
            margin-bottom: 10px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        
        .btn:hover {
            background-color: var(--btn-hover-bg);
        }

        .btn-logout { 
            background-color: red !important;
            color: white !important; 
        }

        .btn-logout:hover {
            background-color: #b30000 !important; /* Merah yang sedikit lebih gelap */
        }

        /* Tampilan untuk mobile */
        @media screen and (max-width: 768px) {
            .container {
                flex-direction: column; 
            }

            .bagian-gambar {
                width: 100%;  
                height: 200px; /* Membatasi tinggi agar gambar tidak mendominasi seluruh layar HP */
            }

            .bagian-menu {
                width: 100%;  
            }
        }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="bagian-gambar">
            <img src="assets/testlogo.jpg" alt="Kampus">
        </div>

        <div class="bagian-menu">
            <?php 
            // Cek Otorisasi (Authorization Check): 
            // Memastikan variabel session 'isadmin' ada DAN bernilai 1 (Admin)
            if (isset($_SESSION['isadmin']) && $_SESSION['isadmin'] == 1): 
            ?>
                <p>Halo, <b><?= $_SESSION['username'] ?></b></p>
                <hr style="width: 100%; border: 0; border-top: 1px solid lightgray; margin-bottom: 20px;">
                
                <a href='views/admin/data_dosen.php' class='btn'>Kelola Dosen</a>
                <a href='views/admin/data_mahasiswa.php' class='btn'>Kelola Mahasiswa</a>
                
                <a href='views/auth/logout.php' class='btn btn-logout'>Logout</a>

            <?php else: ?>
                <h3>Selamat Datang</h3>
                <p>Silakan login terlebih dahulu.</p>
                <br>
                
                <a href='views/auth/login.php' class='btn'>Login Akun</a>
                
            <?php endif; ?>
        </div>
        
    </div>
</body>
</html>