<?php
session_start();
require_once(__DIR__ . "/../../class/grup.php");

// Memastikan user tidak hanya sekadar login, melainkan juga memiliki identitas NRP Mahasiswa
// mencegah role lain (dosen & admin) mengakses halaman ini dengan memanipulasi URL
if (!isset($_SESSION['username']) || empty($_SESSION['nrp_mahasiswa'])) {
    header("Location: ../auth/login.php"); exit;
}

// memastikan parameter idgrup ada dan merupakan angka untuk mencegah manipulasi URL
if (!isset($_GET['idgrup']) || !is_numeric($_GET['idgrup'])) {
    header("Location: ../dashboard/homemahasiswa.php"); exit;
}

$idgrup = (int)$_GET['idgrup'];
$grupObj = new Grup();
$grup = $grupObj->getGrupById($idgrup);

// hentikan eksekusi jika grup tidak ditemukan
if (!$grup) { die("Grup tidak ditemukan."); }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Grup: <?= htmlspecialchars($grup['nama']) ?></title>
    <script src="../../assets/jquery/jquery-3.7.1.js"></script>
    <style>
        /* Adaptasi tema secara otomatis (Dark/Light Mode) */
        @media (prefers-color-scheme: light) {
            :root {
                --bg-color: #ffffff;
                --text-color: #111111;
                --card-bg: #ffffff;
                --border-color: #ddd;
                --label-color: #555;
            }
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg-color: #000000;
                --text-color: #ffffff;
                --card-bg: #1a1a1a;
                --border-color: #333;
                --label-color: #aaa;
            }
        }

        body { 
            font-family: sans-serif; margin: 20px; 
            background: var(--bg-color); color: var(--text-color);
        }
        .btn-back { text-decoration: none; color: green; font-size: 14px; }
        h2 { margin-top: 5px; }

        .tabs button { 
            padding: 10px 20px;
            background: var(--card-bg); color: var(--text-color);
            border: 1px solid var(--border-color);
        }
        .active-tab { 
            font-weight: bold; border-bottom: 2px solid var(--bg-color) !important;
            opacity: 0.7;
        }
        .tab-content { 
            border: 1px solid var(--border-color); padding: 20px; display: none; 
        }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid var(--border-color); padding: 10px; text-align: left; }
        th { background-color: rgba(128, 128, 128, 0.1); }
        .poster-thumb { max-width: 80px; }

        /* layout untuk mobile */
        @media screen and (max-width: 768px) {
            .tabs button { display: block; width: 100%; margin-bottom: 5px; }

            table, thead, tbody, th, td, tr { display: block; }
            thead tr { position: absolute; top: -9999px; left: -9999px; } 
            
            tr { 
                margin-bottom: 15px; 
                border: 1px solid var(--border-color);
                background: var(--card-bg); 
                overflow: hidden;
            }
            
            td { 
                border: none; border-bottom: 1px solid var(--border-color); 
                position: relative; padding-left: 50%; text-align: right; 
            }

            td::before { 
                content: attr(data-label); 
                position: absolute; left: 10px; top: 10px; width: 45%; 
                text-align: left; font-weight: bold; 
                color: var(--label-color); 
            }
            
            td:last-child { border-bottom: none; }
            td[data-label="Poster"] { text-align: center; padding-left: 0; padding-top: 40px;}
        }
    </style>
</head>
<body>

    <div class="header-section">
        <a href="../dashboard/homemahasiswa.php" class="btn-back">← Kembali ke Dashboard</a>
        <h2><?= htmlspecialchars($grup['nama']) ?></h2>
    </div>

    <div class="tabs">
        <button class="tab-link active-tab" onclick="openTab('member')">Daftar Member</button>
        <button class="tab-link" onclick="openTab('event')">Daftar Event</button>
    </div>

    <div id="member" class="tab-content" style="display: block;">
        <h3>Anggota Grup</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="member-data">
                <tr><td colspan="4" style="text-align:center;">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>

    <div id="event" class="tab-content">
        <h3>Jadwal Event</h3>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Event</th>
                    <th>Jenis</th>
                    <th>Keterangan</th>
                    <th>Poster</th>
                </tr>
            </thead>
            <tbody id="event-data">
                <tr><td colspan="5" style="text-align:center;">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        function openTab(tabName) {
            // Sembunyikan seluruh kontainer konten tab terlebih dahulu
            $(".tab-content").hide();
            // Lepaskan penanda visual aktif dari seluruh tombol tab
            $(".tab-link").removeClass("active-tab");
            
            // Tampilkan panel konten yang dipilih oleh user
            $("#" + tabName).show();
            
            // Menemukan tombol pemicu secara dinamis untuk ditandai sebagai tab yang aktif
            $(".tab-link").each(function() {
                if ($(this).attr('onclick').includes(tabName)) {
                    $(this).addClass("active-tab");
                }
            });
        }

        $(document).ready(function() {
            var idgrup = <?= $idgrup ?>;
            var url = "../../controllers/grup/detil_grup_mahasiswa_process.php";
            $.get(url, { action: "load_members", idgrup: idgrup }, function(data) {
                $("#member-data").html(data);
            });

            $.get(url, { action: "load_events", idgrup: idgrup }, function(data) {
                $("#event-data").html(data);
            });
        });
    </script>

</body>
</html>