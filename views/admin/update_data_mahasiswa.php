<?php
session_start();
require_once(__DIR__ . "/../../class/mahasiswa.php");
require_once(__DIR__ . "/../../class/akun.php");

if (!isset($_GET['nrp'])) {
    echo "NRP tidak ditemukan.";
    exit;
}

$nrp = $_GET['nrp'];
$mhsObj = new Mahasiswa();
$akunObj = new Akun();

$dataMhs = $mhsObj->getMahasiswaByNrp($nrp);
$dataAkun = $akunObj->getAkunByNrp($nrp);

if (!$dataMhs) {
    die("Data mahasiswa dengan NRP $nrp tidak ditemukan!");
}

$username = $dataAkun['username'] ?? "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data Mahasiswa</title>
    <script src="../../assets/jquery/jquery-3.7.1.js"></script>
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

        .area-gambar {
            flex: 1;
            background-color: #1a3d4d; 
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .area-gambar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .area-form {
            flex: 1;
            display: flex;
            padding: 20px;
            overflow-y: auto; 
        }

        .form-wrapper {
            width: 100%;
            max-width: 450px;
            margin: auto; 
            padding-top: 20px;
            padding-bottom: 20px;
        }

        h2 {
            font-size: 2rem;
            margin-bottom: 25px;
            color: var(--primary-text-color);
            text-align: center;
        }

        label {
            font-size: 0.9rem;
            margin-bottom: 5px;
            display: block;
            font-weight: bold;
            color: var(--primary-text-color);
        }

        input[type="text"],
        input[type="password"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 14px;
            font-size: 1rem;
            margin-bottom: 15px;
            box-sizing: border-box;
            border: 1px solid lightgray;
            background-color: white;
        }

        input[type="file"] {
            margin-bottom: 20px;
            width: 100%;
        }

        .current-photo {
            margin-bottom: 15px;
            border: 1px solid #ddd;
            padding: 5px;
            display: inline-block;
            text-align: center;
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
            background-color: var(--secondry-text-color);
        }

        .btn-kembali {
            display: block;
            width: 100%;
            text-align: center;
            padding: 14px;
            margin-top: 10px;
            text-decoration: none;
            color: var(--primary-text-color); 
            /* border: 1px solid var(--primary-text-color); */
            box-sizing: border-box;
            font-weight: bold;
        }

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

        @media screen and (max-width: 768px) {
            .area-gambar {
                display: none;
            }
            .area-form {
                padding: 20px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

    <div class="area-gambar">
        <img src="../../assets/testlogo.jpg" alt="Gambar Visual">
    </div>

    <div class="area-form">
        <div class="form-wrapper">
            <h2>Update Data Mahasiswa</h2>

            <form action="../../controllers/admin/data_mahasiswa_process.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="nrp_lama" value="<?= $dataMhs['nrp'] ?>">

                <label>NRP</label>
                <input type="text" id="input_nrp" name="nrp" value="<?= $dataMhs['nrp'] ?>" required maxlength="9" pattern="\d{9}" title="NRP harus terdiri dari 9 digit angka" placeholder="Contoh: 510125178">

                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="<?= $dataMhs['nama'] ?>" required maxlength="45" placeholder="Contoh: Lamine Yamal">

                <label>Username Akun</label>
                <input type="text" name="username" value="<?= $username ?>" required maxlength="20" placeholder="Contoh: lamine_yamal">

                <label>Gender</label>
                <select name="gender">
                    <option value="Pria" <?= $dataMhs['gender'] == "Pria" ? "selected" : "" ?>>Pria</option>
                    <option value="Wanita" <?= $dataMhs['gender'] == "Wanita" ? "selected" : "" ?>>Wanita</option>
                </select>

                <label>Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" value="<?= $dataMhs['tanggal_lahir'] ?>" required>

                <label>Angkatan</label>
                <input type="number" id="input_angkatan" name="angkatan" value="<?= $dataMhs['angkatan'] ?>" required min="2000" max="2026" placeholder="Contoh: 2025">

                <label>Foto Saat Ini</label>
                <div class="current-photo">
                    <?php
                        $ext = $dataMhs['foto_extention'];
                        $pathFoto = "../../upload/" . $dataMhs['nrp'] . "." . $ext;
                        
                        if (!empty($ext) && file_exists($pathFoto)) {
                            echo "<img src='$pathFoto?t=" . time() . "' style='max-width: 100px; height: auto; display:block;'>";
                        } else {
                            echo "<span style='color: gray; font-style: italic;'>Belum ada foto</span>";
                        }
                    ?>
                </div>

                <label>Ganti Foto (Opsional)</label>
                <input type="file" name="foto" accept="image/*">

                <button type="submit" name="update">Simpan Perubahan</button>
                <a href="data_mahasiswa.php" class="btn-kembali">Kembali</a>
            </form>
        </div>
    </div>

<script>
$(document).ready(function() {
    // Mencegah input selain angka pada NRP
    $('#input_nrp').on('input', function() {
        var nilaiMurni = $(this).val().replace(/[^0-9]/g, '');
        $(this).val(nilaiMurni);
    });

    // Mencegah input selain angka pada Angkatan dan membatasinya maksimal 4 digit
    $('#input_angkatan').on('input', function() {
        var nilaiMurni = $(this).val().replace(/[^0-9]/g, '');
        
        if (nilaiMurni.length > 4) {
            nilaiMurni = nilaiMurni.substring(0, 4);
        }
        
        $(this).val(nilaiMurni);
    });
});
</script>

</body>
</html>