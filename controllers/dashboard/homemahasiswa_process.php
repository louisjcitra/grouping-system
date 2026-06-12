<?php
session_start();
require_once(__DIR__ . "/../../class/grup.php");

// melempar kembali ke form login jika user belum ada session yang aktif
if (!isset($_SESSION['username'])) {
    header("Location: ../../views/auth/login.php"); exit;
}

$username = $_SESSION['username'];
$grupObj = new Grup();

if (isset($_POST['join_group'])) {
    $kode = trim($_POST['kode_pendaftaran']);
    // Menyerahkan pengecekan validitas kode
    $result = $grupObj->joinGrupByKode($kode, $username);
    if ($result['status'] == 'success') {
        header("Location: ../../views/dashboard/homemahasiswa.php?msg=" . urlencode($result['msg']));
    } else {
        header("Location: ../../views/dashboard/homemahasiswa.php?error=" . urlencode($result['msg']));
    }
    exit;
}

if (isset($_GET['leave_group'])) {
    // type-casting ke int untuk sanitasi data inputan dasar dari URL untuk mencegah manipulasi SQL Injection
    $idgrup = (int)$_GET['leave_group'];
    // memastikan user hanya bisa mengeluarkan dirinya sendiri
    if ($grupObj->leaveGrup($idgrup, $username)) {
        header("Location: ../../views/dashboard/homemahasiswa.php?msg=Berhasil keluar dari grup.");
    } else {
        header("Location: ../../views/dashboard/homemahasiswa.php?error=Gagal keluar grup.");
    }
    exit;
}

header("Location: ../../views/dashboard/homemahasiswa.php");
?>