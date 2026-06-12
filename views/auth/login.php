<?php
session_start();

// Mencegah user yang sudah login untuk mengakses halaman form login kembali.
if (isset($_SESSION['username'])) {
    $already_logged_in = "Anda sudah login sebagai '<b>{$_SESSION['username']}</b>'. Silakan Logout terlebih dahulu.";
} else {
    $already_logged_in = false;
}

// Mengambil pesan error dari session (jika ada gagal login sebelumnya) 
$error = "";
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Akun</title>
    
    <style>
        * {
            box-sizing: border-box;
        }

        /* Definisi Variabel Warna (default: light mode) */
        :root {
            --main-bg-color: #ffffff; 
            --primary-text-color: #000000; 
            --secondry-text-color: #333333;
            --border-color: lightgray;
            --btn-bg: black;
            --btn-hover-bg: #333333;
            --btn-text: white;
        }

        /* Adaptasi tema secara otomatis (Dark/Light Mode) */
        @media (prefers-color-scheme: dark) {
            :root {
                --main-bg-color: #000000;
                --primary-text-color: #ffffff;
                --secondry-text-color: #cfcfcf;
                --border-color: #333333;
                --btn-bg: white;
                --btn-hover-bg: #e0e0e0;
                --btn-text: black;
            }
        }
        
        @media (prefers-color-scheme: light) {
            :root {
                --main-bg-color: #a9a9a9; 
                --primary-text-color: #111111;
            }
        }

        /* Layout Utama (Split Screen) */
        body {
            margin: 0;
            padding: 0;
            font-family: sans-serif;
            height: 100vh;
            display: flex;
            background: var(--main-bg-color);
            color: var(--primary-text-color);
        }

        /* Area Gambar di sebelah kiri */
        .area-gambar {
            flex: 1; 
            background-color: white;
        }

        .area-gambar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Area Form Login di sebelah kanan */
        .area-form {
            flex: 1; 
            display: flex;
            justify-content: center; 
            align-items: center;    
            padding: 20px;
            background-color: var(--main-bg-color);
        }

        .form-wrapper {
            width: 100%;
            max-width: 450px; 
        }

        h2 {
            font-size: 2rem; 
            margin-bottom: 25px;
            color: var(--primary-text-color); 
        }

        label {
            font-size: 1rem;
            margin-bottom: 8px;
            display: block;
            font-weight: bold;
        }

        input[type="text"], 
        input[type="password"] {
            width: 100%;
            padding: 14px;     
            font-size: 1.2rem;    
            margin-bottom: 20px;
            border: 1px solid var(--border-color); 
        }

        button {
            width: 100%;
            padding: 14px;     
            font-size: 1rem;
            font-weight: bold;
            border: none;
            margin-top: 10px;
            background-color: var(--btn-bg);
            color: var(--btn-text);
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: var(--btn-hover-bg);
        }

        /* Tampilan untuk mobile */
        @media screen and (max-width: 768px) {
            /* Sembunyikan gambar pada layar kecil agar fokus penuh pada form login */
            .area-gambar {
                display: none; 
            }
            
            .area-form {
                flex: 1;
                padding: 20px;
            }

            .form-wrapper {
                max-width: 100%; 
            }
        }
    </style>
</head>
<body>

    <div class="area-gambar">
        <img src="../../assets/testlogo.jpg" alt="Login Visual">
    </div>

    <div class="area-form">
        <div class="form-wrapper">
            <h2>Login Akun</h2>
            
            <?php if ($already_logged_in): ?>
                <p><?= $already_logged_in ?></p>
                <br>
                <a href="../../index.php" style="text-decoration: none; color: blue;">Kembali ke Home</a> | 
                <a href="logout.php" style="text-decoration: none; color: red;">Logout</a>

            <?php else: ?>
                <?php if (!empty($error)): ?>
                    <p style="color: red; margin-bottom: 20px;"><?= $error ?></p>
                <?php endif; ?>

                <form action="../../controllers/auth/login_process.php" method="POST">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="Masukkan username" maxlength="20">

                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Masukkan password">

                    <button type="submit" name="login">LOGIN</button>
                </form>
            <?php endif; ?>
            
        </div>
    </div>

</body>
</html>