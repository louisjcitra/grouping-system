<?php
session_start();
require_once(__DIR__ . "/../../class/grup.php");

// memastikan request berasal dari user yang sudah login dengan role mahasiswa, bukan dosen atau admin yang memanipulasi URL
if (!isset($_SESSION['username'])) {
    echo "Sesi habis, silakan login ulang."; exit;
}

$grupObj = new Grup();
$username_login = $_SESSION['username'];
$action = $_REQUEST['action'] ?? '';
// type-casting ke int untuk memastikan idgrup yang diterima adalah angka, mencegah manipulasi URL
$idgrup = isset($_REQUEST['idgrup']) ? (int)$_REQUEST['idgrup'] : 0;

if ($action == 'load_members') {
    $res = $grupObj->getMembers($idgrup);
    
    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            // Jika record mahasiswa (NRP) kosong, maka kolom akan diisi oleh identitas dosen (NPK).
            $id_tampil = !empty($row['nrp_mahasiswa']) ? $row['nrp_mahasiswa'] : $row['npk_dosen'];
            
            // deteksi apakah baris data tersebut adalah milik user yang sedang login saat ini
            $is_me = ($row['username'] == $username_login);
            $bgStyle = $is_me ? 'background-color: transparent;' : '';
            
            // cek role
            if ($row['status_anggota'] == 'owner') {
                $statusHtml = 'Pembuat Grup';
            } else {
                $statusHtml = 'Member';
            }
            // Memberikan penanda khusus "(Anda)" jika baris tersebut merepresentasikan akun user aktif
            if ($is_me) $statusHtml .= ' <b>(Anda)</b>';

            echo "<tr style='$bgStyle'>";
            echo "<td data-label='ID'>$id_tampil</td>";
            echo "<td data-label='Username'>".htmlspecialchars($row['username'])."</td>";
            echo "<td data-label='Nama Lengkap'>".htmlspecialchars($row['nama_lengkap'])."</td>";
            echo "<td data-label='Status'>$statusHtml</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4' style='text-align:center'>Tidak ada anggota.</td></tr>";
    }
}

elseif ($action == 'load_events') {
    $res = $grupObj->getGroupEvents($idgrup);

    if ($res->num_rows > 0) {
        while ($evt = $res->fetch_assoc()) {
            $poster_html = "-";
            if(!empty($evt['poster_extension'])){
                $src = "../../upload/" . $evt['idevent'] . "." . $evt['poster_extension'];
                $poster_html = "<a href='$src' target='_blank'><img src='$src' class='poster-thumb'></a>";
            }
            
            // konversi format waktu database ke tampilan yang lebih ramah pengguna, misal: "25 Des 2024, 14:30"
            $tgl = date('d M Y, H:i', strtotime($evt['tanggal']));

            echo "<tr>";
            echo "<td data-label='Tanggal' style='white-space: nowrap;'>$tgl</td>";
            echo "<td data-label='Judul'><b>".htmlspecialchars($evt['judul'])."</b><br><small style='color:gray;'> ".htmlspecialchars($evt['judul-slug'])."</small></td>";
            echo "<td data-label='Jenis'>".$evt['jenis']."</td>";
            echo "<td data-label='Keterangan'>".nl2br(htmlspecialchars($evt['keterangan']))."</td>";
            echo "<td data-label='Poster' style='text-align: center;'>$poster_html</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5' style='text-align:center; color:gray; padding:20px;'>Belum ada event yang dijadwalkan.</td></tr>";
    }
}
?>