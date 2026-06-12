<?php
session_start();
require_once(__DIR__ . "/../../class/grup.php");

// Memastikan user tidak hanya sekadar login, melainkan juga memiliki identitas NPK Dosen
// mencegah role lain (mahasiswa & admin) mengakses halaman ini dengan memanipulasi URL
if (!isset($_SESSION['username']) || empty($_SESSION['npk_dosen'])) {
    header("Location: ../../views/auth/login.php");
    exit;
}

if (isset($_POST['btn_simpan'])) {
    // type casting agar menutup celah manipulasi SQL Injection
    $idgrup = (int)$_POST['idgrup'];
    $username_login = $_SESSION['username'];
    
    $nama_baru = trim($_POST['nama']);
    $jenis_baru = $_POST['jenis'];
    $deskripsi_baru = trim($_POST['deskripsi']);

    // Menolak request jika data nama dan jenis dikirim dalam keadaan kosong.
    if (empty($nama_baru) || empty($jenis_baru)) {
        $_SESSION['error'] = "Nama dan Jenis grup tidak boleh kosong.";
        header("Location: ../../views/grup/edit_grup.php?idgrup=" . $idgrup);
        exit;
    }

    $grupObj = new Grup();
    
    // validasi ulang hak kepemilikan sebelum update grup
    if ($grupObj->updateGrup($idgrup, $username_login, $nama_baru, $deskripsi_baru, $jenis_baru)) {
        // Dialihkan kembali ke dashboard utama dosen
        header("Location: ../../views/dashboard/homedosen.php?status=grup_updated");
        exit;
    } else {
        // Menyimpan pesan error sistem
        $_SESSION['error'] = "Gagal memperbarui grup.";
        header("Location: ../../views/grup/edit_grup.php?idgrup=" . $idgrup);
        exit;
    }
}

header("Location: ../../views/dashboard/homedosen.php");
exit;
?>