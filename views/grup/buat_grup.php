<?php
session_start();
// Memastikan user tidak hanya sekadar login, melainkan juga memiliki identitas NPK Dosen
// mencegah role lain (mahasiswa & admin) mengakses halaman ini dengan memanipulasi URL
if (!isset($_SESSION['username']) || empty($_SESSION['npk_dosen'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Grup Baru</title>
    <style>
        /* Adaptasi tema secara otomatis (Dark/Light Mode) */
        @media (prefers-color-scheme: dark) {
            :root {
                --main-bg-color: #000000;
                --card-shadow-color: #333333;
                --primary-text-color: #ffffff;
                --secondry-text-color: #cfcfcf;
                --btn-hover-bg: #e0e0e0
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

        body {
            margin: 0;
            padding: 0;
            font-family: sans-serif;
            height: 100vh;
            display: flex;
            background: var(--main-bg-color);
        }
        /* layout kiri = gambar */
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

        /* layout kanan = form input */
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
            color: var(--primary-text-color);
            display: block;
            font-weight: bold;
        }

        input[type="text"], 
        textarea, 
        select {
            width: 100%;
            padding: 14px;     
            font-size: 1rem;    
            margin-bottom: 20px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            font-family: sans-serif; 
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
            font-weight: bold;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: var(--primary-text-color);
        }

        .error-msg {
            color: red;
            background: #ffe6e6;
            padding: 10px;
            border: 1px solid red;
            margin-bottom: 20px;
        }

        /* layout untuk mobile */
        @media screen and (max-width: 768px) {
            .area-gambar { display: none; }
            .area-form { flex: 1; padding: 20px; }
            .form-wrapper { max-width: 100%; }
        }
    </style>
</head>
<body>

    <div class="area-gambar">
        <img src="../../assets/testlogo.jpg" alt="Visual">
    </div>

    <div class="area-form">
        <div class="form-wrapper">
            <h2>Buat Grup Baru</h2>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="error-msg"><?= $_SESSION['error'] ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="../../controllers/grup/buat_grup_process.php" method="POST">
    
                <label for="nama">Nama Grup</label>
                <input type="text" id="nama" name="nama" required maxlength="45" placeholder="Contoh: Web Development Bootcamp">

                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Contoh: Ruang diskusi interaktif untuk pengembangan aplikasi web..."></textarea>

                <label for="jenis">Jenis Grup</label>
                <select id="jenis" name="jenis" required>
                    <option value="Publik">Publik</option>
                    <option value="Privat">Privat</option>
                </select>

                <button type="submit" name="tambah_grup">Buat Grup</button>
            </form>

            <a href="../dashboard/homedosen.php" class="back-link">Batal dan Kembali</a>
        </div>
    </div>

</body>
</html>