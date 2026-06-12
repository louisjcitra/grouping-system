<?php
session_start();
require_once(__DIR__ . "/../../class/grup.php");

// Menolak akses jika pengguna belum ada di session aplikasi
if (!isset($_SESSION['username'])) {
    header("Location: ../../views/auth/login.php");
    exit;
}

$grupObj = new Grup();
$username_login = $_SESSION['username'];

// Memastikan parameter aksi hapus dan ID grup target tersedia sebelum diproses
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    // type-casting ke int untuk sanitasi data inputan dasar dari URL
    $idgrup = (int)$_GET['id'];

    // Mengirimkan '$username_login' ke dalam method hapusGrup untuk memverifikasi kepemilikan grup, sehingga
    // user tidak bisa asal menebak dan menghapus ID grup milik dosen lain via URL.
    if ($grupObj->hapusGrup($idgrup, $username_login)) {
        header("Location: ../../views/dashboard/homedosen.php?status=sukses&msg=Grup berhasil dihapus");
    } else {
        header("Location: ../../views/dashboard/homedosen.php?status=error&msg=Gagal menghapus grup");
    }
    exit;
}

header("Location: ../../views/dashboard/homedosen.php");
exit;
?>