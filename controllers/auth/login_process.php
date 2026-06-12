<?php
session_start();
require_once(__DIR__ . "/../../class/akun.php");

if (!isset($_POST['login'])) {
    header("Location: ../../views/auth/login.php");
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

$akunObj = new Akun();

// Ambil data akun dari database
$result = $akunObj->getAkunByUsername($username);

if ($result->num_rows == 1) {
    $akun = $result->fetch_assoc();

    if (password_verify($password, $akun['password'])) {
        // Set session
        $_SESSION['username'] = $akun['username'];
        $_SESSION['isadmin'] = $akun['isadmin'];
        $_SESSION['nrp_mahasiswa'] = $akun['nrp_mahasiswa'];
        $_SESSION['npk_dosen'] = $akun['npk_dosen'];
        
        // Cek role
        if ($akun['isadmin'] == 1) {
            header("Location: ../../index.php");
        } else if (!empty($akun['nrp_mahasiswa'])) {
            header("Location: ../../views/dashboard/homemahasiswa.php");
        } else if (!empty($akun['npk_dosen'])) {
            header("Location: ../../views/dashboard/homedosen.php");
        } else {
            session_unset();
            session_destroy();
            
            // Mulai session baru khusus untuk melempar pesan error
            session_start(); 
            $_SESSION['error'] = "Akses ditolak: Akun Anda tidak memiliki Role (Dosen/Mahasiswa) yang valid!";
            header("Location: ../../views/auth/login.php");
        }
        exit;

    } else {
        // Password salah
        $_SESSION['error'] = "Password salah!";
        header("Location: ../../views/auth/login.php");
        exit;
    }
} else {
    // Username tidak ditemukan
    $_SESSION['error'] = "Username tidak ditemukan!";
    header("Location: ../../views/auth/login.php");
    exit;
}
?>