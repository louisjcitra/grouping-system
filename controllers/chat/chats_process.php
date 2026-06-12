<?php
session_start();

require_once(__DIR__ . "/../../class/chat.php"); 
require_once(__DIR__ . "/../../class/thread.php");

// Memastikan respon dari server berupa JSON 
header('Content-Type: application/json');

// Tolak akses dan kembalikan pesan error jika pengguna belum login
if (!isset($_SESSION['username'])) {
    echo json_encode(['status' => 'error', 'msg' => 'Login diperlukan']);
    exit;
}

$username = $_SESSION['username'];

$chatObj = new Chat(); 
$threadObj = new Thread();

// Mengambil data permintaan dari frontend
$action = $_REQUEST['action'] ?? '';

if ($action == 'load_threads') {
    // Load daftar thread (sidebar kiri)
    // Casting (int) memastikan parameter yang masuk murni berupa angka untuk mencegah SQL Injection
    $idgrup = (int)$_GET['idgrup'];
    $res = $threadObj->getThreads($idgrup);
    $html = '';

    while ($row = $res->fetch_assoc()) {
        $statusLabel = !empty($row['status']) ? $row['status'] : 'Open';
        $statusClass = ($statusLabel == 'Open') ? 'color:green' : 'color:red';
        
        // Membatasi panjang judul agar tidak merusak tampilan sidebar, dengan menambahkan "..." jika terlalu panjang
        $judul_asli = $row['judul_topik'] ?? '(Tanpa Judul)';
        $judul = htmlspecialchars(mb_strimwidth($judul_asli, 0, 40, "..."));

        $html .= '
        <div class="thread-item" onclick="openThread('.$row['idthread'].')" style="padding:15px; border-bottom:1px solid #ddd;">
            <div style="font-weight:bold;">'.$judul.'</div>
            <div style="font-size:12px; color:gray;">
                <span style="'.$statusClass.'">'.$statusLabel.'</span> | 
                '.$row['nama_pembuat'].' | '.date('d M Y, H:i', strtotime($row['tanggal_pembuatan'])).'
            </div>
        </div>';
    }
    echo json_encode(['status' => 'success', 'html' => $html]);
}

elseif ($action == 'load_chats') {
    // Load rangkaian isi chat (layar kanan)  
    $idthread = (int)$_GET['idthread']; // Casting (int) untuk keamanan
    $info = $threadObj->getThreadInfo($idthread);
    $chats = $chatObj->getChats($idthread);
    
    $currentStatus = !empty($info['status']) ? $info['status'] : 'Open';
    $html = '';
    
    while ($c = $chats->fetch_assoc()) {
        // Menentukan posisi ballon chat (Kanan untuk milik sendiri, Kiri untuk orang lain)
        $isMe = ($c['username_pembuat'] == $username);
        $classBubble = $isMe ? 'mine' : 'others';
        $timestamp = date('d M Y, H:i', strtotime($c['tanggal_pembuatan'])); 
        $html .= '<div class="bubble ' . $classBubble . '">';
        $html .= '<span class="sender">' . htmlspecialchars($c['nama_pengirim']) . '</span>';
        $html .= '<span>' . nl2br(htmlspecialchars($c['isi'])) . '</span><br>';
        $html .= '<span class="time">' . $timestamp . '</span>';
        $html .= '</div>';
    }

    echo json_encode([
        'status' => 'success',
        'html' => $html,
        'judul' => $info['judul_topik'],
        'is_closed' => ($currentStatus != 'Open'), 
        'is_owner' => ($info['username_pembuat'] == $username)
    ]);
}

elseif ($action == 'send_chat') {
    // Menyimpan chat baru ke database
    $idthread = (int)$_POST['idthread']; // Casting (int) untuk keamanan
    $isi = $_POST['isi'];
    
    $info = $threadObj->getThreadInfo($idthread);
    $currentStatus = !empty($info['status']) ? $info['status'] : 'Open';
    
    // Cegah pengiriman pesan jika status sudah 'Close'
    if ($currentStatus != 'Open') {
        echo json_encode(['status' => 'error', 'msg' => 'Thread sudah ditutup, tidak bisa mengirim pesan.']);
    } else {
        $chatObj->sendChat($idthread, $username, $isi);
        echo json_encode(['status' => 'success']);
    }
}

elseif ($action == 'create_thread') {
    // Membuat thread baru di grup tertentu
    $idgrup = (int)$_POST['idgrup']; // Casting (int) untuk keamanan
    $isi = $_POST['isi']; 

    if ($threadObj->createThread($idgrup, $username, $isi)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Gagal buat thread']);
    }
}

elseif ($action == 'close_thread') {
    // Lock / close thread agar tidak bisa dikirim pesan baru lagi
    $idthread = (int)$_POST['idthread']; // Casting (int) untuk keamanan
    
    if ($threadObj->closeThread($idthread, $username)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Gagal menutup thread (mungkin Anda bukan pemilik topik ini)']);
    }
}
?>