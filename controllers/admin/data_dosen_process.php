<?php
session_start();
require_once(__DIR__ . "/../../class/dosen.php");
require_once(__DIR__ . "/../../class/akun.php");

$dosenObj = new Dosen();
$akunObj = new Akun();

if (isset($_POST['tambah'])) {
    $npk = $_POST['npk'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek apakah NPK sudah ada
    if ($dosenObj->cekNpk($npk)) {
        echo "<script>alert('Error: NPK $npk sudah terdaftar.'); window.location.href='../../views/admin/data_dosen.php';</script>";
        exit;
    }

    if ($akunObj->cekUsername($username)) {
        echo "<script>alert('Error: Username sudah digunakan! Silakan pilih username lain.'); window.location.href='../../views/admin/data_dosen.php';</script>";
        exit;
    }

    // Upload foto 
    $ext = "";
    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        $ext = pathinfo($foto, PATHINFO_EXTENSION);
        $filename = $nama . "_" . $npk . "." . $ext;
        
        if(!move_uploaded_file($_FILES['foto']['tmp_name'], "../../upload/" . $filename)){
             echo "<script>alert('Gagal upload foto!');</script>";
        }
    }

    // Insert ke tabel dosen
    $dosenObj->tambahDosen($npk, $nama, $ext);

    // Insert ke tabel Akun
    if (!$akunObj->tambahAkunDosen($username, $password, $npk)) {
        echo "<script>alert('Gagal menambah akun!');</script>";
    }

    header("Location: ../../views/admin/data_dosen.php");
    exit;
}

if (isset($_POST['update'])) {
    $npk = $_POST['npk']; 
    $nama = $_POST['nama'];
    $nama_lama = $_POST['nama_lama']; 
    $username = $_POST['username'];

    $dataAkun = $akunObj->getAkunByNpk($npk);
    $usernameLama = $dataAkun['username'];

    if ($username != $usernameLama && $akunObj->cekUsername($username)) {
        echo "<script>alert('Error: Username sudah digunakan orang lain! Pilih yang lain.'); window.location.href='../../views/admin/data_dosen.php';</script>";
        exit;
    }

    // Ambil data lama untuk cek ekstensi foto
    $dataLama = $dosenObj->getDosenByNpk($npk);
    $ext = $dataLama['foto_extension'] ?? "";
    
    $pathLama = "../../upload/" . $nama_lama . "_" . $npk . "." . $ext;

    // Skenario 1: Upload foto baru
    if (!empty($_FILES['foto']['name'])) {
        // Hapus file lama jika ada
        if (!empty($ext) && file_exists($pathLama)) {
            unlink($pathLama);
        }

        $foto = $_FILES['foto']['name'];
        $ext = pathinfo($foto, PATHINFO_EXTENSION); 
        $filename = $nama . "_" . $npk . "." . $ext; 
        
        move_uploaded_file($_FILES['foto']['tmp_name'], "../../upload/" . $filename);
    } 
    // Skenario 2: Tidak upload foto, tapi nama berubah
    else if ($nama != $nama_lama && !empty($ext)) {
        $pathBaru = "../../upload/" . $nama . "_" . $npk . "." . $ext;
        if (file_exists($pathLama)) {
            rename($pathLama, $pathBaru);
        }
    }

    // Update tabel dosen
    $dosenObj->updateDosen($npk, $nama, $ext);
    // Update tabel akun
    $akunObj->updateAkunDosen($username, $npk); 

    header("Location: ../../views/admin/data_dosen.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $npk = $_GET['hapus'];

    $data = $dosenObj->getDosenByNpk($npk);
    $ext = $data['foto_extension'] ?? "";
    $nama = $data['nama'] ?? "";

    if (!empty($ext) && !empty($nama)) {
        $path = "../../upload/" . $nama . "_" . $npk . "." . $ext;
        if (file_exists($path)) {
            unlink($path); // Hapus file dari folder upload
        }
    }
    // Hapus akun dosen
    $akunObj->hapusAkunDosen($npk); 
    
    // Hapus data dosen
    $dosenObj->hapusDosen($npk);

    header("Location: ../../views/admin/data_dosen.php");
    exit;
}

// Jika diakses langsung tanpa parameter
header("Location: ../../views/admin/data_dosen.php");
exit;
?>