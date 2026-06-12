<?php
session_start();
require_once(__DIR__ . "/../../class/mahasiswa.php");

$mhsObj = new Mahasiswa();

// Jumlah baris data yang ditampilkan per halaman
$data_per_page = 3;

// Ambil nomor halaman aktif dari URL. Jika tidak ada, default ke halaman 1
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;

// Tentukan indeks awal data (offset) untuk LIMIT pada query SQL
$halaman_awal = ($halaman > 1) ? ($halaman * $data_per_page) - $data_per_page : 0;

// Hitung total halaman yang dibutuhkan berdasarkan jumlah keseluruhan data mahasiswa
$total_data = $mhsObj->getTotalMahasiswa();
$total_halaman = ceil($total_data / $data_per_page);

// Ambil data mahasiswa yang sudah dibatasi sesuai halaman aktif
$result = $mhsObj->getAllMahasiswa($data_per_page, $halaman_awal);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Mahasiswa</title>
    <script src="../../assets/jquery/jquery-3.7.1.js"></script>
    <style>
        /* Base Styling */
        label {
            font-weight: bold;
        }

        body {
            font-family: sans-serif;
            margin: 20px;
            background: var(--main-bg-color);
            color: var(--primary-text-color);
        }
        a {
            color: green;
        }

        /* Pembagian Kolom Form (Kiri) dan Tabel (Kanan) menggunakan Flexbox */
        .container {
            display: flex;
            flex-direction: row;
            align-items: flex-start;
        }

        .bagian-kiri {
            width: 30%; 
            margin-right: 30px; 
            padding: 15px;
            border: 1px solid #ddd;
        }

        .bagian-kanan {
            width: 70%;
        }

        /* Menambahkan input date, number, dan select agar konsisten dengan input text */
        input[type="text"], 
        input[type="password"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 5px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        .btn { 
            text-decoration: none; 
            padding: 5px 10px; 
            background: #ddd; 
            color: black; 
            border: 1px solid #999; 
            margin-right: 5px;
            display: inline-block; 
            transition: background-color 0.3s ease;
        }

        .btn-warning {
            background-color: #ffc107;
            color: black;
        }
        
        .btn-warning:hover {
            background-color: #e0a800; 
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c82333; 
        }

        button[name="tambah"] {
            width: 100%;
            box-sizing: border-box; 
            padding: 5px;     
            font-size: 1rem;
            font-weight: bold;
            border: none;
            margin-top: 10px;
            background-color: var(--btn-bg);
            color: var(--btn-text);
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button[name="tambah"]:hover {
            background-color: var(--btn-hover-bg);
        }

        /* Adaptasi tema secara otomatis (dark / light mode) */
        @media (prefers-color-scheme: dark) {
            :root {
                --main-bg-color: #000000;
                --card-shadow-color: #333333;
                --primary-text-color: #ffffff;
                --secondry-text-color: #cfcfcf;
                --btn-bg: white;
                --btn-hover-bg: #e0e0e0;
                --btn-text: black;
            }
        }

        @media (prefers-color-scheme: light) {
            :root {
                --main-bg-color: #ffffff;
                --card-shadow-color: #878787;
                --primary-text-color: #111111;
                --secondry-text-color: #333333;
                --btn-bg: black;
                --btn-hover-bg: #333333;
                --btn-text: white;
            }
        }

        /* tampilan untuk mobile */
        @media screen and (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .bagian-kiri {
                width: 100%; 
                margin-right: 0;
                margin-bottom: 20px;
                box-sizing: border-box; 
            }

            .bagian-kanan {
                width: 100%; 
            }

            table {
                font-size: 12px; 
            }
        }
    </style>
</head>
<body>

<h2>Data Mahasiswa</h2>

<div class="container">

    <div class="bagian-kiri">
        <h3>Tambah Data</h3>
        <form action="../../controllers/admin/data_mahasiswa_process.php" method="POST" enctype="multipart/form-data">
            <label>NRP</label><br>
            <input type="text" id="input_nrp" name="nrp" required maxlength="9" pattern="\d{9}" 
                title="NRP harus terdiri dari 9 digit angka" placeholder="Contoh: 510125001"><br>

            <label>Nama</label><br>
            <input type="text" name="nama" required maxlength="45" placeholder="Contoh: Lamine Yamal"><br>

            <label>Username</label><br>
            <input type="text" name="username" required maxlength="20" placeholder="Contoh: lamine_yamal"><br>

            <label>Gender</label><br>
            <select name="gender" required>
                <option value="Pria">Pria</option>
                <option value="Wanita">Wanita</option>
            </select><br>

            <label>Tanggal Lahir</label><br>
            <input type="date" name="tanggal_lahir" required><br>

            <label>Angkatan</label><br>
            <input type="number" id="input_angkatan" name="angkatan" required min="2000" max="2026" placeholder="Contoh: 2025"><br>

            <label>Password Akun</label><br>
            <input type="password" name="password" required placeholder="Ketik password..."><br>

            <label>Foto</label><br>
            <input type="file" name="foto" accept="image/*"><br><br>

            <button type="submit" name="tambah">Tambah</button>
        </form>
    </div>

    <div class="bagian-kanan">
        <h3>Daftar Mahasiswa</h3>
        
        <table border="1" cellspacing="0" cellpadding="5" width="100%">
            <thead>
                <tr>
                    <th>NRP</th>
                    <th>Nama</th>
                    <th>Gender</th>
                    <th>Angkatan</th>
                    <th>Foto</th>
                    <th style="text-align: center; white-space: nowrap;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row = $result->fetch_assoc()) {
                    $ext = $row['foto_extention'] ?? "";
                    $fotoPath = "../../upload/" . $row['nrp'] . "." . $ext;
                    
                    // agar foto terbaru langsung muncul sesaat setelah di-update
                    $imgTag = (!empty($ext) && file_exists($fotoPath)) 
                              ? "<img src='$fotoPath?t=" . time() . "' width='50'>" 
                              : "-";

                    echo "<tr>
                            <td>{$row['nrp']}</td>
                            <td>{$row['nama']}</td>
                            <td>{$row['gender']}</td>
                            <td>{$row['angkatan']}</td>
                            <td align='center'>$imgTag</td>
                            <td align='center' style='white-space: nowrap;'>
                                <a href='update_data_mahasiswa.php?nrp={$row['nrp']}' class='btn btn-warning'>Update</a>
                                <a href='../../controllers/admin/data_mahasiswa_process.php?hapus={$row['nrp']}' class='btn btn-danger' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>

        <br>
        <div>
            <?php
            // Tombol 'Previous' aktif jika posisi halaman saat ini bukan di halaman pertama
            if ($halaman > 1) {
                echo "<a href='?halaman=" . ($halaman - 1) . "'>Previous</a> ";
            }

            // Render daftar nomor halaman sekaligus menandai halaman aktif (bold)
            for ($i = 1; $i <= $total_halaman; $i++) {
                if ($i == $halaman) {
                    echo "<b>$i</b> ";
                } else {
                    echo "<a href='?halaman=$i'>$i</a> ";
                }
            }

            // Tombol 'Next' aktif jika posisi halaman belum mencapai batas akhir total halaman
            if ($halaman < $total_halaman) {
                echo "<a href='?halaman=" . ($halaman + 1) . "'>Next</a>";
            }
            ?>
        </div>
    </div>

</div>

<br>
<a href='../../index.php'>Kembali ke Dashboard</a>

<script>
$(document).ready(function() {
    // Memastikan input NRP hanya bisa diisi angka 
    $('#input_nrp').on('input', function() {
        var nilaiMurni = $(this).val().replace(/[^0-9]/g, '');
        $(this).val(nilaiMurni);
    });

    // Memastikan input Angkatan hanya angka dan membatasi panjang inputan maksimal 4 digit
    $('#input_angkatan').on('input', function() {
        var nilaiMurni = $(this).val().replace(/[^0-9]/g, '');
        
        // Mencegah user mengetik lebih dari 4 digit secara manual
        if (nilaiMurni.length > 4) {
            nilaiMurni = nilaiMurni.substring(0, 4);
        }
        
        $(this).val(nilaiMurni);
    });
});
</script>

</body>
</html>