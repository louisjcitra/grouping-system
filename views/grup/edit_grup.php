<?php
session_start();
require_once(__DIR__ . "/../../class/grup.php");

// Memastikan user tidak hanya sekadar login, melainkan juga memiliki identitas NPK Dosen
// mencegah role lain (mahasiswa & admin) mengakses halaman ini dengan memanipulasi URL
if (!isset($_SESSION['username']) || empty($_SESSION['npk_dosen'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['idgrup']) || !is_numeric($_GET['idgrup'])) {
    header("Location: ../dashboard/homedosen.php");
    exit;
}

$idgrup = (int)$_GET['idgrup'];
$username_login = $_SESSION['username'];

$grupObj = new Grup();
$data_grup = $grupObj->getGrupById($idgrup);

// Mencegah dosen lain memanipulasi data grup yang bukan miliknya melalui modifikasi ID di URL
if (!$data_grup || $data_grup['username_pembuat'] != $username_login) {
    echo "<script>alert('Akses ditolak. Anda bukan pemilik grup ini.'); window.location.href='../dashboard/homedosen.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Grup</title>
    <style>
        body { 
            margin: 0; 
            padding: 0; 
            font-family: sans-serif; 
            height: 100vh; 
            display: flex; 
            background: var(--main-bg-color);
            color: var(--primary-text-color);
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
        }
        label { 
            font-size: 1rem;
            margin-bottom: 8px; 
            display: block; 
            font-weight: bold; 
        }

        input[type="text"], textarea, select {
            width: 100%; padding: 14px; font-size: 1rem; margin-bottom: 20px;
            box-sizing: border-box; border: 1px solid #ccc; font-family: sans-serif;
        }
        
        input:disabled { 
            background-color: #eee; 
            color: #555; 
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

        /* Adaptasi tema secara otomatis (Dark/Light Mode) */
        @media (prefers-color-scheme: dark) {
            :root {
                --main-bg-color: #000000;
                --card-shadow-color: #333333;
                --primary-text-color: #ffffff;
                --secondry-text-color: #cfcfcf;
            }
        }

        @media (prefers-color-scheme: light) {
            :root {
                --main-bg-color: #ffffff;
                --card-shadow-color: #878787;
                --primary-text-color: #111111;
                --secondry-text-color: #333333;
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
            <h2>Ubah Data Grup</h2>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="error-msg"><?= $_SESSION['error'] ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="../../controllers/grup/edit_grup_process.php" method="POST">
                <input type="hidden" name="idgrup" value="<?= $idgrup ?>">

                <label for="nama">Nama Grup</label>
                <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($data_grup['nama']) ?>" required maxlength="45" placeholder="Contoh: Web Development Bootcamp">

                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Contoh: Ruang diskusi interaktif untuk pengembangan aplikasi web..."><?= htmlspecialchars($data_grup['deskripsi']) ?></textarea>

                <label for="jenis">Jenis Grup</label>
                <select id="jenis" name="jenis">
                    <option value="Publik" <?= ($data_grup['jenis'] == 'Publik') ? 'selected' : '' ?>>Publik</option>
                    <option value="Privat" <?= ($data_grup['jenis'] == 'Privat') ? 'selected' : '' ?>>Privat</option>
                </select>

                <label>Kode Pendaftaran (Tidak dapat diubah)</label>
                <input type="text" value="<?= htmlspecialchars($data_grup['kode_pendaftaran']) ?>" disabled>

                <button type="submit" name="btn_simpan">Simpan Perubahan</button>
            </form>

            <a href="../dashboard/homedosen.php" class="back-link">Batal dan Kembali</a>
        </div>
    </div>

</body>
</html>