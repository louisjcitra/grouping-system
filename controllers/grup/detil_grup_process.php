<?php
session_start();
require_once(__DIR__ . "/../../class/grup.php");
require_once(__DIR__ . "/../../class/event.php");

// // Menolak langsung request jika session user tidak valid atau ID Grup target tidak disertakan
// if (!isset($_SESSION['username']) || !isset($_REQUEST['idgrup'])) {
//     echo json_encode(['status' => 'error', 'msg' => 'Akses ditolak']);
//     exit;
// }

// $idgrup = (int)$_REQUEST['idgrup'];
// $username_login = $_SESSION['username'];
// $grupObj = new Grup();

// // Memastikan data grup ada dan user yang mengakses benar-benar pemilik grup tersebut.
// $grupInfo = $grupObj->getGrupById($idgrup);
// if (!$grupInfo || $grupInfo['username_pembuat'] != $username_login) {
//     echo json_encode(['status' => 'error', 'msg' => 'Bukan pemilik grup']);
//     exit;
// }

$idgrup = (int)$_GET['idgrup'];
$username_login = $_SESSION['username'];

$grupObj = new Grup();
$res_grup = $grupObj->getGrupById($idgrup);

$eventObj = new Event();

// 1. Terapkan logika ganda seperti di frontend
$is_creator = ($res_grup['username_pembuat'] == $username_login);
$is_member  = $grupObj->cekMember($idgrup, $username_login);

// Jika bukan pembuat dan juga bukan member, tolak akses sama sekali
if (!$res_grup || (!$is_creator && !$is_member)) {
    echo '<tr><td colspan="8">Akses ditolak. Anda bukan bagian dari grup ini.</td></tr>';
    exit;
}

// 2. Proteksi Aksi Modifikasi (Sangat Penting!)
// Mengizinkan member masuk berarti mereka bisa melihat tabel (request GET).
// Namun, kita harus memastikan HANYA CREATOR yang bisa melakukan request POST (Ubah, Hapus, Tambah).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$is_creator) {
    echo json_encode(['status' => 'error', 'msg' => 'Hanya pemilik grup yang dapat melakukan aksi ini.']);
    exit;
}

if (isset($_POST['ajax_action'])) {
    header('Content-Type: application/json');
    $response = ['status' => 'error', 'msg' => 'Terjadi kesalahan'];

    if ($_POST['ajax_action'] == 'add_member') {
        $target_user = $_POST['username'];
        $rows = $grupObj->addMember($idgrup, $target_user);
        // Pengecekan row count database untuk membedakan antara insert baru atau kondisi duplikat
        if ($rows > 0) {
            $response = ['status' => 'success', 'msg' => "Member berhasil ditambahkan!"];
        } else {
            $response = ['status' => 'warning', 'msg' => "Member sudah ada di grup."];
        }
    } 

    elseif ($_POST['ajax_action'] == 'delete_member') {
        $target_user = $_POST['username'];
        // Pemilik grup dilarang menghapus dirinya sendiri dari daftar anggotanya sendiri
        if($target_user == $username_login) {
            $response = ['status' => 'error', 'msg' => "Tidak bisa menghapus diri sendiri."];
        } else {
            if($grupObj->deleteMember($idgrup, $target_user)){
                $response = ['status' => 'success', 'msg' => "Member berhasil dihapus."];
            }
        }
    }

    elseif ($_POST['ajax_action'] == 'save_event') {
        $idevent = !empty($_POST['idevent']) ? $_POST['idevent'] : null;
        $judul = $_POST['judul'];
        $judul_slug = $_POST['judul_slug'];
        $jenis = $_POST['jenis']; 
        $tanggal = $_POST['tanggal'];
        $keterangan = $_POST['keterangan'];

        if (empty($judul) || empty($tanggal)) {
            echo json_encode(['status' => 'error', 'msg' => "Judul dan Tanggal wajib diisi."]); exit;
        }

        // Membuat folder upload otomatis jika belum tersedia di server
        $target_dir = "../../upload/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
        $success = false; $target_id = 0;

        // Jika parameter ID event dikirim, maka sistem beralih ke mode UPDATE, jika kosong menjadi INSERT
        if ($idevent) { 
            if ($eventObj->updateEvent($idevent, $idgrup, $judul, $judul_slug, $jenis, $tanggal, $keterangan)) {
                $success = true; $target_id = $idevent;
            }
        } else { 
            $new_id = $eventObj->addEvent($idgrup, $judul, $judul_slug, $jenis, $tanggal, $keterangan);
            if ($new_id) {
                $success = true; $target_id = $new_id;
            }
        }

        if ($success) {
            if (!empty($_FILES['poster']['name'])) {
                $ext = pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION);
                $target_file = $target_dir . $target_id . "." . $ext;
                if(move_uploaded_file($_FILES['poster']['tmp_name'], $target_file)) {
                    $eventObj->updatePoster($target_id, $ext);
                }
            }
            $response = ['status' => 'success', 'msg' => "Data event berhasil disimpan."];
        } else {
            $response = ['status' => 'error', 'msg' => "Gagal menyimpan ke database."];
        }
    }
    elseif ($_POST['ajax_action'] == 'delete_event') {
        $idevent = $_POST['idevent'];
        $evtData = $eventObj->getEventById($idevent, $idgrup);
        
        if ($evtData) {
            if ($eventObj->deleteEvent($idevent)) {
                // Menghapus file poster dari folder upload
                if(!empty($evtData['poster_extension'])) {
                    $file_path = "../../upload/" . $idevent . "." . $evtData['poster_extension'];
                    if(file_exists($file_path)) unlink($file_path);
                }
                $response = ['status' => 'success', 'msg' => "Event berhasil dihapus."];
            }
        }
    }

    echo json_encode($response);
    exit;
}

if (isset($_GET['ajax_load_table'])) {
    $res = $grupObj->getMembers($idgrup);

    while ($member = $res->fetch_assoc()): 
        // menentukan identitas unik (NRP untuk Mahasiswa / NPK untuk Dosen)
        $id_tampil = !empty($member['nrp_mahasiswa']) ? $member['nrp_mahasiswa'] : $member['npk_dosen'];
        $is_owner_row = ($member['status_anggota'] == 'owner');
    ?>
        <tr style="<?= $is_owner_row ? 'font-weight:bold;' : '' ?>">
            <td data-label="ID Pengguna"><?= $id_tampil ?></td>
            <td data-label="Username"><?= $member['username'] ?></td>
            <td data-label="Nama Lengkap"><?= $member['nama_lengkap'] ?? '-' ?></td>
            
            <?php if ($is_creator): ?>
                <td data-label="Aksi" style="text-align:center;">
                    <?php if ($is_owner_row): ?> 
                        <span style="color:green; font-weight:bold;">(Owner)</span>
                    <?php else: ?> 
                        <a href="#" class="btn-delete" data-user="<?= $member['username'] ?>">Hapus</a> 
                    <?php endif; ?>
                </td>
            <?php else: ?>
                <td data-label="Status">
                    <?php 
                        if ($is_owner_row) echo "Pembuat Grup";
                        elseif ($member['username'] == $username_login) echo "Member <b>(Anda)</b>";
                        else echo "Member";
                    ?>
                </td>
            <?php endif; ?>
        </tr>
    <?php endwhile; exit;
}

if (isset($_GET['ajax_load_events'])) {
    $res = $eventObj->getEventsByGrup($idgrup);
    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()): 
            $poster_cell = "-";
            if(!empty($row['poster_extension'])){
                $src = "../../upload/" . $row['idevent'] . "." . $row['poster_extension'];
                $poster_cell = "<a href='$src' target='_blank'><img src='$src' style='height:50px;'></a>";
            }
        ?>
            <tr>
                <?php if (!$is_creator): ?>
                    <td data-label="Tanggal"><?= date('d M Y, H:i', strtotime($row['tanggal'])) ?></td>
                    <td data-label="Event">
                        <b><?= htmlspecialchars($row['judul']) ?></b><br>
                        <small style="color:gray;"> <?= htmlspecialchars($row['judul-slug']) ?></small>
                    </td>
                    <td data-label="Jenis"><?= htmlspecialchars($row['jenis']) ?></td>
                    <td data-label="Keterangan"><?= htmlspecialchars($row['keterangan']) ?></td>
                    <td data-label="Poster" style="text-align:center;"><?= $poster_cell ?></td>
                
                <?php else: ?>
                    <td data-label="Judul"><?= htmlspecialchars($row['judul']) ?></td>
                    <td data-label="Slug"><?= htmlspecialchars($row['judul-slug']) ?></td>
                    <td data-label="Tanggal"><?= date('d-m-Y H:i', strtotime($row['tanggal'])) ?></td>
                    <td data-label="Keterangan"><?= htmlspecialchars($row['keterangan']) ?></td>
                    <td data-label="Jenis"><?= htmlspecialchars($row['jenis']) ?></td>
                    <td data-label="Poster" style="text-align:center;"><?= $poster_cell ?></td>
                    <td data-label="Ubah" style="text-align:center;">
                        <a href="#" class="btn-edit-event" data-id="<?= $row['idevent'] ?>">Ubah</a>
                    </td>
                    <td data-label="Hapus" style="text-align:center;">
                        <a href="#" class="btn-delete-event" data-id="<?= $row['idevent'] ?>">Hapus</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile;
    } else {
        echo "<tr><td colspan='8' style='text-align:center; color:gray;'>Belum ada event.</td></tr>";
    }
    exit;
}

if (isset($_GET['ajax_get_event'])) {
    header('Content-Type: application/json');
    $idevent = (int)$_GET['ajax_get_event'];
    echo json_encode($eventObj->getEventById($idevent, $idgrup));
    exit;
}

if (isset($_GET['ajax_search'])) {
    $keyword = $_GET['keyword'];
    $res = $grupObj->searchCandidates($keyword, $idgrup, $username_login);
    
    if ($res && $res->num_rows > 0) {
        echo '<h4>Hasil Pencarian:</h4><table><thead><tr><th>ID (NRP/NPK)</th><th>Nama</th><th>Peran</th><th>Aksi</th></tr></thead><tbody>';
        while ($row = $res->fetch_assoc()) {
            echo '<tr>
                    <td data-label="ID (NRP/NPK)">'.$row['id_unik'].'</td>
                    <td data-label="Nama">'.$row['nama'].'</td>
                    <td data-label="Peran">'.$row['role'].'</td>
                    <td data-label="Aksi" style="text-align: center;"><a href="#" class="btn-add" data-user="'.$row['username'].'">Tambah</a></td>
                  </tr>';
        }
        echo '</tbody></table>';
    } else { 
        echo '<p style="color:gray">Tidak ditemukan.</p>'; 
    }
    exit;
}
?>