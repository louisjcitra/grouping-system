<?php
session_start();
require_once(__DIR__ . "/../../class/grup.php");
require_once(__DIR__ . "/../../class/dosen.php"); // Asumsi ada class Dosen untuk ambil nama

// Memastikan user tidak hanya sekadar login, melainkan juga memiliki identitas NPK Dosen
// mencegah role lain (mahasiswa & admin) mengakses halaman ini dengan memanipulasi URL
if (!isset($_SESSION['username']) || empty($_SESSION['npk_dosen'])) {
    header("Location: ../auth/login.php");
    exit;
}

$grupObj = new Grup();
$dosenObj = new Dosen(); 

$username = $_SESSION['username'];
$npk = $_SESSION['npk_dosen'];

$dataDosen = $dosenObj->getDosenByNpk($npk);
// jika nama dosen di database kosong, gunakan username dari session sebagai nama sapaan 
$nama_sapaan = $dataDosen['nama'] ?? $username;

// Mengambil seluruh grup yang diampu oleh dosen bersangkutan
$listGrup = $grupObj->getGrupByDosen($username);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Home Dosen</title>
    <style>
        /* base styling */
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

        hr {
            border: 0;
            border-top: 1px solid var(--primary-text-color);
            margin-bottom: 20px; /* Jarak dari garis ke elemen di bawahnya */
        }
        
        h2 {
            margin-top: 20px; /* Jarak dari elemen di atasnya ke judul */
            margin-bottom: 10px;
        }

        .user-info {
            margin-bottom: 20px;
            font-size: 18px; 
            line-height: 1.25; 
        }

        table {
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }
        th, td { 
            border: 1px solid var(--primary-text-color); 
            padding: 10px; 
            text-align: left; 
        }
        th { 
            background-color: var(--main-bg-color); 
            white-space: nowrap;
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

        .btn-create, .btn-chat {
            background-color: #25D366;
            color: white !important; 
            border: 1px solid #1da851;
        }
        .btn-create:hover, .btn-chat:hover {
            background-color: #1da851;
        }

        .btn-detail {
            background-color: #17a2b8;
            color: white !important;
            border: 1px solid #117a8b;
        }
        .btn-detail:hover {
            background-color: #138496; 
        }

        .btn-edit {
            background-color: #ffc107;
            color: black !important;
            border: 1px solid #d39e00;
        }
        .btn-edit:hover {
            background-color: #e0a800; 
        }

        .btn-delete {
            background-color: #dc3545;
            color: white !important;
            border: 1px solid #bd2130;
        }
        .btn-delete:hover {
            background-color: #c82333; 
        }

        .top-bar {
            display: flex;
            justify-content: space-between; 
            align-items: center; 
        }

        .profile-pic {
            width: 85px; 
            height: 85px; 
            border-radius: 50%; 
            object-fit: cover; 
            border: 2px solid #ccc; 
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
        @media screen and (max-width: 768px) {
            
            thead { display: none; }

            table, tbody, tr, td { display: block; width: 100%; box-sizing: border-box; }

            tr { margin-bottom: 20px; border: 2px solid var(--primary-text-color); }

            td::before {
                content: attr(data-label); 
                font-weight: bold;
                display: block; 
                color: #555;
            }
            
            td { text-align: left; border: none; border-bottom: 1px solid #ccc; }
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div class="header-left">
            <h1>Dashboard Dosen</h1>
            <div class="user-info">
                Selamat datang, <b><?= htmlspecialchars($nama_sapaan) ?></b><br>
                <a href="../auth/ganti_password.php">Ganti Password</a> | <a href="../auth/logout.php">Logout</a>
            </div>
        </div>
        
        <div class="header-right">
            <?php 
                // Ambil ekstensi dari array data dosen
                $ekstensi_dosen = $dataDosen['foto_extension'] ?? ''; 
                
                // Susun nama file sesuai format di folder upload (Nama_NPK)
                $path_foto_dosen = "../../upload/" . $dataDosen['nama'] . "_" . $npk . "." . $ekstensi_dosen;
                $path_pencarian_file = __DIR__ . "/../../upload/" . $dataDosen['nama'] . "_" . $npk . "." . $ekstensi_dosen;
                
                // Cek apakah file memiliki ekstensi dan benar-benar ada di folder
                if (empty($ekstensi_dosen) || !file_exists($path_pencarian_file)) {
                    $path_foto_dosen = "../../assets/default_profile.png"; 
                }
            ?>
            <img src="<?= htmlspecialchars($path_foto_dosen) ?>" alt="Foto Profil Dosen" class="profile-pic">
        </div>
    </div>

    <hr>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert <?= ($_GET['status']=='sukses') ? 'alert-success' : 'alert-error' ?>">
            <?= htmlspecialchars($_GET['msg']) ?>
        </div>
    <?php endif; ?>

    <h2>Daftar Grup</h2>
    <a href="../grup/buat_grup.php" class="btn btn-create">+ Buat Grup Baru</a>

    <?php if ($listGrup->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Nama Grup</th>
                    <th>Jenis</th>
                    <th>Member</th>
                    <th>Kode</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $listGrup->fetch_assoc()): ?>
                <tr>
                    <td data-label="Nama Grup"><?= htmlspecialchars($row['nama']) ?></td>
                    <td data-label="Jenis"><?= htmlspecialchars($row['jenis']) ?></td>
                    <td data-label="Member"><?= htmlspecialchars($row['total_member']) ?></td>
                    <td data-label="Kode"><?= htmlspecialchars($row['kode_pendaftaran']) ?></td>
                    
                    <td data-label="Aksi" style="text-align: center;">
                        <a href="../grup/detil_grup.php?idgrup=<?= $row['idgrup'] ?>" class="btn btn-detail">Detail</a>
                        <a href="../chat/chats.php?idgrup=<?= $row['idgrup'] ?>" class="btn btn-chat">Chat</a>
                        
                        <?php if ($row['username_pembuat'] == $username): ?>
                            <a href="../grup/edit_grup.php?idgrup=<?= $row['idgrup'] ?>" class="btn btn-edit">Ubah</a>
                            <a href="../../controllers/dashboard/homedosen_process.php?aksi=hapus&id=<?= $row['idgrup'] ?>" class="btn btn-delete" onclick="return confirm('Yakin hapus grup ini?')">Hapus</a>
                        <?php else: ?>
                            <a href="../../controllers/dashboard/homedosen_process.php?aksi=keluar&id=<?= $row['idgrup'] ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin keluar dari grup ini?')">Keluar</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Anda belum memiliki grup. Silakan buat grup baru.</p>
    <?php endif; ?>

</body>
</html>