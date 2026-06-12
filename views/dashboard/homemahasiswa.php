<?php
session_start();
require_once(__DIR__ . "/../../class/grup.php");
require_once(__DIR__ . "/../../class/mahasiswa.php");

// Memastikan user tidak hanya sekadar login, melainkan juga memiliki identitas NRP Mahasiswa
// mencegah role lain (dosen & admin) mengakses halaman ini dengan memanipulasi URL
if (!isset($_SESSION['username']) || empty($_SESSION['nrp_mahasiswa'])) {
    header("Location: ../auth/login.php"); exit;
}

$username_mahasiswa = $_SESSION['username'];
$nrp_mahasiswa = $_SESSION['nrp_mahasiswa'];
$mhsObj = new Mahasiswa();
// Panggil semua data mahasiswa berdasarkan NRP
$dataMahasiswa = $mhsObj->getMahasiswaByNrp($nrp_mahasiswa); 

$nama_asli = $dataMahasiswa['nama'] ?? null;
$nama_sapaan = $nama_asli ? $nama_asli : $username_mahasiswa;

$grupObj = new Grup();
$joined_groups = $grupObj->getJoinedGroups($username_mahasiswa);
$available_groups = $grupObj->getAvailableGroups($username_mahasiswa);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>
    <style>
        body { 
            font-family: sans-serif; 
            margin: 20px; 
            background: var(--main-bg-color);
            color: var(--primary-text-color);
        }

        h1 {
            margin-top: 0; /* Menghilangkan jarak kosong di atas judul */
            margin-bottom: 5px;
        }

        a {
            color: green;
        }

        h2 {
            margin-top: 20px;
            margin-bottom: 10px;
        }

        .user-info {
            margin-bottom: 20px;
            font-size: 18px; 
            line-height: 1.25; 
        }

        hr {
            border: 0;
            border-top: 1px solid var(--primary-text-color);
            margin-bottom: 20px;
        }

        .btn { 
            text-decoration: none; 
            padding: 5px 10px; 
            background: #ddd; 
            color: black; 
            border: 1px solid #999; 
            margin-right: 5px;
            display: inline-block; 
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-detail { 
            background-color: #17a2b8; 
            color: white !important; 
            border: 1px solid #117a8b; 
        }

        .btn-detail:hover { 
            background-color: #138496; 
        }

        .btn-join, .btn-chat { 
            background-color: #25D366; 
            color: white !important; 
            border: 1px solid #1da851; 
        }

        .btn-join:hover, .btn-chat:hover { 
            background-color: #1da851; 
        }

        .btn-delete { 
            background-color: #dc3545; 
            color: white !important; 
            border: 1px solid #bd2130; 
        }

        .btn-delete:hover { 
            background-color: #c82333; 
        }

        .input-kode {
            padding: 6px; 
            border: 1px solid #ccc;
            background-color: var(--main-bg-color);
            color: var(--primary-text-color);
            box-sizing: border-box;
        }

        .join-container {
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
            display: inline-block; 
        }
        .join-container input { 
            padding: 5px; 
            margin-right: 5px; 
        }
        .btn-submit { 
            padding: 5px 15px;
            background-color: #ddd; 
            border: 1px solid #999; 
        }

        .alert { 
            padding: 10px; 
            margin-bottom: 15px; 
            font-size: 14px;  
        }
        .alert-success { 
            color: #155724; 
            background-color: #d4edda; 
            border: 1px solid #c3e6cb; 
        }
        .alert-error { 
            color: #721c24; 
            background-color: #f8d7da; 
            border: 1px solid #f5c6cb; 
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px; 
        }
        th { 
            background-color: transparent; 
            font-weight: bold; 
            text-align: left; 
            white-space: nowrap;
        }
        th, td { 
            border: 1px solid #ccc; 
            padding: 10px; 
            /* font-size: 14px;  */
        }

        .top-bar {
            display: flex;
            justify-content: space-between; 
            align-items: center; /* Ubah ke center agar teks dan foto sejajar di tengah secara vertikal */
        }

        .profile-pic {
            width: 85px; /* Ubah ke 85px atau sesuaikan selera */
            height: 85px; /* Ubah ke 85px atau sesuaikan selera */
            border-radius: 50%; 
            object-fit: cover; 
            border: 2px solid #ccc; 
            /* margin-top: 5px; -> Baris ini dihapus saja */
        }

        /* Adaptasi tema secara otomatis (Dark/Light Mode) */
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

        /* layout untuk mobile */
        @media (max-width: 768px)  {
            table, thead, tbody, th, td, tr { display: block; }
            thead tr { position: absolute; top: -9999px; left: -9999px; }
            
            tr { 
                border: 1px solid var(--card-shadow-color); 
                margin-bottom: 15px; 
                background-color: var(--main-bg-color);
                color: var(--primary-text-color);
            
            }

            td {
                border: none;
                border-bottom: 1px solid var(--card-shadow-color);
                position: relative;
                padding-left: 35%; 
                min-height: 25px;
            }
            
            td:before {
                position: absolute;
                top: 10px;
                left: 10px;
                width: 30%;
                padding-right: 10px;
                white-space: nowrap;
                content: attr(data-label); 
                font-weight: bold;
                color: var(--secondry-text-color);
            }

            td:last-child {
                text-align: center;
                padding-left: 10px; 
                padding-top: 40px; 
                padding-bottom: 15px;
                background-color: rgba(128, 128, 128, 0.1); 
                border-bottom: none;
            }

            td:last-child:before {
                width: 100%;
                left: 0;
                top: 10px;
                text-align: center;
            }

            .join-container { display: block; }
            .join-container input { width: 100%; box-sizing: border-box; margin-bottom: 10px; }
            .btn-submit { width: 100%; }
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div class="header-left">
            <h1>Dashboard Mahasiswa</h1>
            <div class="user-info">
                Selamat datang, <b><?= htmlspecialchars($nama_sapaan) ?></b><br>
                <a href="../auth/ganti_password.php">Ganti Password</a> | <a href="../auth/logout.php">Logout</a>
            </div>
        </div>
        
        <div class="header-right">
            <?php 
                // Ambil ekstensi dari array data mahasiswa
                $ekstensi_mhs = $dataMahasiswa['foto_extention'] ?? '';
                
                // Susun nama file sesuai format di folder upload (NRP)
                $path_foto_mhs = "../../upload/" . $nrp_mahasiswa . "." . $ekstensi_mhs;
                $path_pencarian_file = __DIR__ . "/../../upload/" . $nrp_mahasiswa . "." . $ekstensi_mhs;
                
                // Cek apakah file memiliki ekstensi dan benar-benar ada di folder
                if (empty($ekstensi_mhs) || !file_exists($path_pencarian_file)) {
                    $path_foto_mhs = "../../assets/default_profile.png"; 
                }
            ?>
            <img src="<?= htmlspecialchars($path_foto_mhs) ?>" alt="Foto Profil Mahasiswa" class="profile-pic">
        </div>
    </div>

    <hr>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <h2>Daftar Grup Saya</h2>
    
    <div style="margin-bottom: 15px; display: inline-block;">
        <form action="../../controllers/dashboard/homemahasiswa_process.php" method="POST" style="margin: 0; display: flex; gap: 5px; align-items: center;">
            <input type="text" id="kode" name="kode_pendaftaran" required placeholder="Masukkan Kode Grup..." style="padding: 5px; border: 1px solid #ccc;">
            <button type="submit" name="join_group" class="btn btn-join">+ Join Grup</button>
        </form>
    </div>

    <?php if ($joined_groups->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Nama Grup</th>
                    <th>Deskripsi</th>
                    <th style="text-align: center; white-space: nowrap;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($group = $joined_groups->fetch_assoc()): ?>
                <tr>
                    <td data-label="Nama Grup"><?= htmlspecialchars($group['nama']) ?></td>
                    <td data-label="Deskripsi"><?= htmlspecialchars($group['deskripsi']) ?></td>
                    <td data-label="Aksi" style="text-align: center; white-space: nowrap;">
                        <a href="../grup/detil_grup_mahasiswa.php?idgrup=<?= $group['idgrup'] ?>" class="btn btn-detail">Detail</a>
                        <a href="../chat/chats.php?idgrup=<?= $group['idgrup'] ?>" class="btn btn-chat">Chat</a>
                        <a href="../../controllers/dashboard/homemahasiswa_process.php?leave_group=<?= $group['idgrup'] ?>" 
                        onclick="return confirm('Yakin keluar dari grup <?= $group['nama'] ?>?');" 
                        class="btn btn-delete">Keluar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Anda belum bergabung dengan grup manapun.</p>
    <?php endif; ?>

    <h3>Grup Publik Tersedia</h3>
    <?php if ($available_groups->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Nama Grup</th>
                    <th>Deskripsi</th>
                    <th>Dibuat Oleh</th>
                    <th style="width: 120px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($group = $available_groups->fetch_assoc()): ?>
                <tr>
                    <td data-label="Nama Grup"><?= htmlspecialchars($group['nama']) ?></td>
                    <td data-label="Deskripsi"><?= htmlspecialchars($group['deskripsi']) ?></td>
                    <td data-label="Dibuat Oleh"><?= htmlspecialchars($group['username_pembuat']) ?></td>
                    <td data-label="Aksi" style="text-align: center;">
                        <a href="#" class="btn btn-join" 
                           onclick="alert('Silakan masukkan Kode Pendaftaran grup ini di kolom atas untuk bergabung.');">
                           Join
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="color: gray; font-style: italic;">Tidak ada grup publik baru yang tersedia.</p>
    <?php endif; ?>

</body>
</html>