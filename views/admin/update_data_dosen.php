<?php
session_start();
require_once(__DIR__ . "/../../class/dosen.php");
require_once(__DIR__ . "/../../class/akun.php");

if (!isset($_GET['npk'])) {
    echo "NPK tidak ditemukan.";
    exit;
}

$npk = $_GET['npk'];
$dosenObj = new Dosen();
$akunObj = new Akun();

$dataDosen = $dosenObj->getDosenByNpk($npk);
$dataAkun = $akunObj->getAkunByNpk($npk);

if (!$dataDosen) {
    die("Data dosen tidak ditemukan!");
}

$username = $dataAkun['username'] ?? "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data Dosen</title>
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
            background-color: #1a4d3d; 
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
            justify-content: center;
            align-items: center;
            padding: 20px;
            overflow-y: auto; 
        }

        .form-wrapper {
            width: 100%;
            max-width: 450px;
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
        input[type="password"] {
            width: 100%;
            padding: 14px;
            font-size: 1rem;
            margin-bottom: 15px;
            box-sizing: border-box;
            border: 1px solid lightgray; 
        }

        input[readonly] {
            background-color: #e9ecef;
            color: #6c757d;
            border-color: #ced4da;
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
            box-sizing: border-box;
            font-weight: bold;
        }

        /* Adaptasi tema secara otomatis (dark / light mode) */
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
                flex: 1;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="area-gambar">
        <img src="../../assets/testlogo.jpg" alt="Logo Samping">
    </div>

    <div class="area-form">
        <div class="form-wrapper">
            <h2>Update Data Dosen</h2>

            <form action="../../controllers/admin/data_dosen_process.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="nama_lama" value="<?= $dataDosen['nama'] ?>">
                
                <label>NPK (Tidak dapat diubah)</label>
                <input type="text" name="npk" value="<?= $dataDosen['npk'] ?>" required readonly maxlength="6" pattern="\d{6}">

                <label>Nama Dosen</label>
                <input type="text" name="nama" value="<?= $dataDosen['nama'] ?>" required maxlength="45" placeholder="Contoh: Pep Guardiola">

                <label>Username Akun</label>
                <input type="text" name="username" value="<?= $username ?>" required maxlength="20" placeholder="Contoh: pep_guardiola">

                <label>Foto Saat Ini</label>
                <div class="current-photo">
                    <?php
                        $ext = $dataDosen['foto_extension'];
                        $pathFoto = "../../upload/" . $dataDosen['nama'] . "_" . $dataDosen['npk'] . "." . $ext;
                        
                        if (!empty($ext) && file_exists($pathFoto)) {
                            echo "<img src='$pathFoto?t=" . time() . "' style='max-width: 100px; height: auto; display: block;'>";
                        } else {
                            echo "<span style='color: gray;'>Belum ada foto</span>";
                        }
                    ?>
                </div>

                <label>Ganti Foto (Opsional)</label>
                <input type="file" name="foto" accept="image/*">

                <button type="submit" name="update">Simpan Perubahan</button>
                
                <a href="data_dosen.php" class="btn-kembali">Kembali</a>
            </form>
        </div>
    </div>

</body>
</html>