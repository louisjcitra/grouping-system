<?php
session_start();
require_once(__DIR__ . "/../../class/akun.php");

// Cegah akses langsung ke file ini jika pengguna belum masuk ke dalam sistem
if (!isset($_SESSION['username'])) {
    header("Location: ../../views/auth/login.php");
    exit;
}

$akunObj = new Akun();

if (isset($_POST['ganti_password'])) {
    $username = $_SESSION['username'];
    
    // Tarik data profil terbaru untuk mencocokkan hash password lama di database
    $result = $akunObj->getAkunByUsername($username);
    $dataUser = $result->fetch_assoc();

    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    // Memastikan pengguna tidak salah mengetik password baru mereka
    if ($password_baru !== $konfirmasi_password) {
        $_SESSION['error'] = "Konfirmasi password baru tidak cocok!";
        header("Location: ../../views/auth/ganti_password.php");
        exit;
    }

    // Memverifikasi kebenaran password lama menggunakan mekanisme hashing bawaan
    if (password_verify($password_lama, $dataUser['password'])) {
        
        // Eksekusi update password ke database
        if ($akunObj->updatePassword($username, $password_baru)) {
            $_SESSION['sukses'] = "Password berhasil diubah!";
        } else {
            $_SESSION['error'] = "Terjadi kesalahan sistem.";
        }
    } else {
        // Gagal jika password lama tidak sesuai dengan hash yang tersimpan
        $_SESSION['error'] = "Password lama salah!";
    }
    // Alihkan kembali ke halaman ganti password untuk menampilkan notifikasi hasil
    header("Location: ../../views/auth/ganti_password.php");
    exit;
}
?>