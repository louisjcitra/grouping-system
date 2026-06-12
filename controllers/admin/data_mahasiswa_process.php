<?php
session_start();
require_once(__DIR__ . "/../../class/mahasiswa.php");
require_once(__DIR__ . "/../../class/akun.php");

$mhsObj = new Mahasiswa();
$akunObj = new Akun();


if (isset($_POST['tambah'])) {
    $nrp = $_POST['nrp'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $gender = $_POST['gender'];
    $tgl = $_POST['tanggal_lahir'];
    $angkatan = $_POST['angkatan'];
    $password = $_POST['password'];

    // Cek apakah nrp sudah ada
    if ($mhsObj->cekNrp($nrp)) {
        echo "<script>alert('NRP sudah terdaftar!'); window.location.href='../../views/admin/data_mahasiswa.php';</script>";
        exit;
    }

    if ($akunObj->cekUsername($username)) {
        echo "<script>alert('Username sudah digunakan! Ganti username lain.'); window.location.href='../../views/admin/data_mahasiswa.php';</script>";
        exit;
    }

    // Upload foto
    $ext = "";
    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        $ext = pathinfo($foto, PATHINFO_EXTENSION);
        $filename = $nrp . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], "../../upload/" . $filename);
    }

    // Insert Data
    $mhsObj->tambahMahasiswa($nrp, $nama, $gender, $tgl, $angkatan, $ext);
    $akunObj->tambahAkunMahasiswa($username, $password, $nrp);

    header("Location: ../../views/admin/data_mahasiswa.php");
    exit;
}

if (isset($_POST['update'])) {
    $nrp_lama = $_POST['nrp_lama'];
    $nrp = $_POST['nrp'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $gender = $_POST['gender'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $angkatan = $_POST['angkatan'];

    // Ambil data lama untuk cek ekstensi foto
    $dataLama = $mhsObj->getMahasiswaByNrp($nrp_lama);
    $ext = $dataLama['foto_extention'] ?? "";

    // Cek upload foto baru
    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        $ext = pathinfo($foto, PATHINFO_EXTENSION);
        $filename = $nrp . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], "../../upload/" . $filename);
    } 
    // Jika NRP berubah tapi foto tidak diupload ulang
    else if ($nrp_lama != $nrp && !empty($ext)) {
        $fileLama = "../../upload/" . $nrp_lama . "." . $ext;
        $fileBaru = "../../upload/" . $nrp . "." . $ext;

        if (file_exists($fileLama)) {
            rename($fileLama, $fileBaru);
        }
    }
    // Update tabel mahasiswa
    $mhsObj->updateMahasiswa($nrp, $nama, $gender, $tgl_lahir, $angkatan, $ext, $nrp_lama);

    // Update tabel akun
    $akunObj->updateAkunMahasiswa($username, $nrp, $nrp_lama);

    header("Location: ../../views/admin/data_mahasiswa.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $nrp = $_GET['hapus'];

    // Ambil data dulu untuk hapus gambarnya
    $data = $mhsObj->getMahasiswaByNrp($nrp);
    $ext = $data['foto_extention'] ?? "";

    if (!empty($ext)) {
        $path = "../../upload/" . $nrp . "." . $ext;
        if (file_exists($path)) {
            unlink($path);
        }
    }

    $akunObj->hapusAkunMahasiswa($nrp);
    $mhsObj->hapusMahasiswa($nrp);

    header("Location: ../../views/admin/data_mahasiswa.php");
    exit;
}

header("Location: ../../views/admin/data_mahasiswa.php");
exit;
?>