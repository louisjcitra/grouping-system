<?php
session_start();
require_once(__DIR__ . "/../../class/grup.php");

// Memastikan user tidak hanya sekadar login, melainkan juga memiliki identitas NPK Dosen
// mencegah role lain (mahasiswa & admin) mengakses halaman ini dengan memanipulasi URL
if (!isset($_SESSION['username']) || empty($_SESSION['npk_dosen'])) {
    header("Location: ../../views/auth/login.php");
    exit;
}

if (isset($_POST['tambah_grup'])) {
    $username_pembuat = $_SESSION['username'];
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $jenis = $_POST['jenis'];

    if (empty($nama) || empty($deskripsi) || !in_array($jenis, ['Privat', 'Publik'])) {
        $_SESSION['error'] = "Semua field harus diisi dengan benar.";
        header("Location: ../../views/grup/buat_grup.php");
        exit;
    }

    $grupObj = new Grup();
    $new_idgrup = $grupObj->tambahGrup($username_pembuat, $nama, $deskripsi, $jenis);

    if ($new_idgrup) {
        // Dialihkan langsung menuju halaman detail dari grup yang baru saja dibuat
        header("Location: ../../views/grup/detil_grup.php?idgrup=$new_idgrup&status=created");
        exit;
    } else {
        // Mengembalikan pesan error kegagalan internal sistem ke halaman form
        $_SESSION['error'] = "Terjadi kesalahan database saat membuat grup.";
        header("Location: ../../views/grup/buat_grup.php");
        exit;
    }
}

header("Location: ../../views/grup/buat_grup.php");
exit;
?>