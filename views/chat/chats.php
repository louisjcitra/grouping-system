<?php

session_start();
require_once(__DIR__ . "/../../class/grup.php");

// Pastikan user sudah login dan mengakses melalui URL yang valid
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php"); 
    exit;
}

// Jika sudah login tapi URL tidak lengkap (idgrup hilang)
if (!isset($_GET['idgrup'])) {
    // Kembalikan ke dashboard masing-masing sesuai rolenya
    if (isset($_SESSION['npk_dosen'])) {
        header("Location: ../dashboard/homedosen.php");
    } elseif (isset($_SESSION['nrp_mahasiswa'])) {
        header("Location: ../dashboard/homemahasiswa.php");
    } else {
        header("Location: ../../index.php"); 
    }
    exit;
}

// Menentukan arah tombol "Kembali" berdasarkan role user
$link_kembali = "../auth/login.php"; 
if (isset($_SESSION['npk_dosen'])) {
    $link_kembali = "../dashboard/homedosen.php";
} elseif (isset($_SESSION['nrp_mahasiswa'])) {
    $link_kembali = "../dashboard/homemahasiswa.php";
}

// Pengambilan data grup
$idgrup = (int)$_GET['idgrup'];
$grupObj = new Grup();
$grup = $grupObj->getGrupById($idgrup);

// Hentikan eksekusi jika grup tidak valid
if (!$grup) {
    echo "<script>alert('Grup tidak ditemukan'); window.location.href='$link_kembali';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Chat Grup: <?= htmlspecialchars($grup['nama']) ?></title>
    <script src="../../assets/jquery/jquery-3.7.1.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Adaptasi tema secara otomatis (Dark/Light Mode) */
        @media (prefers-color-scheme: light) {
            :root {
                --bg-color: #ffffff;
                --sidebar-bg: #f2f2f2;      
                --text-color: #000000;
                --border-color: #cccccc;
                --bubble-mine: #dcf8c6;
                --bubble-others: #ffffff;
                --btn-color: #008000;
                --input-bg: #ffffff;
                --btn-hover-bg: #006600; 
                --thread-hover-bg: #e6e6e6; 
            }
        }
        
        @media (prefers-color-scheme: dark) {
            :root {
                --bg-color: #121212;
                --sidebar-bg: #1e1e1e; 
                --text-color: #e0e0e0;
                --border-color: #333333;
                --bubble-mine: #054d44; 
                --bubble-others: #2a2a2a; 
                --btn-color: #00a884;
                --input-bg: #2a2a2a;
                --btn-hover-bg: #008f6f; 
                --thread-hover-bg: #2a2a2a; 
            }
        }

        /* Main layout dan styling dasar */
        body { 
            font-family: sans-serif; 
            margin: 0; 
            height: 100vh; /* Memastikan aplikasi memenuhi 100% tinggi layar */
            display: flex; 
            flex-direction: column; 
            background: var(--bg-color);
            color: var(--text-color);
        }
        
        a { text-decoration: none; color: var(--btn-color); }

        .header { 
            padding: 10px; 
            background: var(--sidebar-bg); 
            border-bottom: 1px solid var(--border-color); 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
        }

        /* Layout Grid Fleksibel: Kiri (sidebar) & Kanan (chat area) */
        .container { 
            display: flex; 
            flex: 1; 
            overflow: hidden; 
        }

        /* sidebar di sebelah kiri berisi daftar topik */
        .sidebar { 
            width: 300px; 
            border-right: 1px solid var(--border-color); 
            display: flex; 
            flex-direction: column; 
            background: var(--sidebar-bg);
        }
        
        .thread-list { flex: 1; overflow-y: auto; }
        
        .thread-item { 
            padding: 10px; 
            border-bottom: 1px solid var(--border-color); 
            background-color: var(--sidebar-bg);
            color: var(--text-color);
            cursor: pointer; 
            transition: background-color 0.2s ease; 
        }

        .thread-item:hover {
            background-color: var(--thread-hover-bg); /* Efek saat di-hover */
        }

        /* Highlight untuk thread yang sedang dibuka */
        .thread-item.active {
            background: var(--bg-color) !important;
            /* background-color: var(--sidebar-bg) !important; */
            color: var(--btn-color) !important; 
            font-weight: bold;
            border-left: 5px solid var(--btn-color);
        }
        .thread-item.active * {
            background: transparent !important;
            background-color: transparent !important;
            color: inherit !important;
        }

        /* chat area dan balloon chat di sebelah kanan */
        .chat-area { 
            flex: 1; 
            display: flex; 
            flex-direction: column; 
            background: var(--bg-color);
        }
        
        .chat-header { 
            padding: 10px; 
            background: var(--sidebar-bg); 
            border-bottom: 1px solid var(--border-color); 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }

        .messages { 
            flex: 1; 
            padding: 20px; 
            overflow-y: auto; 
            display: flex; 
            flex-direction: column; 
        }

        /* Ballon Chat */
        .bubble { 
            padding: 10px; 
            margin-bottom: 5px; 
            border: 1px solid var(--border-color);
            max-width: 75%; 
            word-wrap: break-word;
            border-radius: 8px; 
        }
        .mine { 
            align-self: flex-end; 
            background: var(--bubble-mine); 
            border: none;
        }
        .others { 
            align-self: flex-start; 
            background: var(--bubble-others); 
        }
        
        .sender { font-weight: bold; font-size: 0.8em; display: block; margin-bottom: 3px; }
        .time { font-size: 0.7em; color: gray; display: block; text-align: right; margin-top: 3px; }

        /* Area input untuk mengirim pesan baru */
        .input-area { 
            padding: 10px; 
            background: var(--sidebar-bg); 
            border-top: 1px solid var(--border-color); 
            display: flex; 
            gap: 10px;
            align-items: flex-end; 
        }
        
        /* Agar Textarea responsif dan bisa menyesuaikan tinggi */
        textarea#txtMsg { 
            flex: 1; 
            padding: 10px; 
            border: 1px solid var(--border-color); 
            border-radius: 5px;
            background: var(--input-bg);
            color: var(--text-color);
            resize: none; /* Hilangkan grip default browser */
            overflow: hidden; 
            min-height: 20px;
            max-height: 120px; 
            font-family: inherit;
            line-height: 1.5;
        }

        .btn-submit, button {
            padding: 10px 15px; 
            background: var(--btn-color);
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
            height: 42px; 
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: var(--btn-hover-bg);
        }

        .btn-new-topic {
            width: 100%;
            background-color: #25D366 !important;
        }

        .btn-new-topic:hover {
            background-color: #1da851 !important;
        }

        .btn-danger, #btnCloseThread { 
            background-color: #dc3545 !important; 
        } 

        .btn-danger:hover, #btnCloseThread:hover { 
            background-color: #c82333 !important; 
        }
        
        #btnCloseThread { background: #d9534f; height: auto; } 

        /* Komponen Modal (Popup) */
        .modal { 
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background: rgba(0,0,0,0.5); align-items: center; justify-content: center; 
        }
        .modal-box { 
            background: var(--sidebar-bg); padding: 20px; width: 90%; max-width: 1650px; 
            border: 1px solid var(--border-color); border-radius: 8px;
        }

        /* Untuk tampilan mobile */
        @media (max-width: 768px) {
            .sidebar { width: 100%; }
            .chat-area { display: none; width: 100%; }
            
            /* Sembunyikan sidebar & tampilkan area chat jika sedang masuk chat */
            body.in-chat .sidebar { display: none; }
            body.in-chat .chat-area { display: flex; }
            
            #btn-mobile-back { 
                display: inline-block !important; 
                background: none; border: none; 
                color: var(--text-color); font-size: 1.5em; margin-right: 10px; padding: 0; 
            }
        }
    </style>
</head>
<body>

<div class="header">
    <div><a href="<?= $link_kembali ?>">← Kembali</a> | <b><?= htmlspecialchars($grup['nama']) ?></b></div>
</div>

<div class="container">
    <div class="sidebar">
        <div style="padding:10px; border-bottom:1px solid #ddd;">
            <button onclick="bukaModalBaru()" class="btn-new-topic">+ Topik Baru</button>
        </div>
        <div id="threadList" class="thread-list">Loading...</div>
    </div>

    <div class="chat-area">
        <div class="chat-header">
            <div style="display: flex; align-items: center;">
                <button id="btn-mobile-back" onclick="closeChat()" style="display:none; margin-right:10px;">←</button>
                <div>
                    <div style="font-size: 1.2em; font-weight: bold;">Thread</div>
                    <div style="font-size: 0.9em; color: gray;"><?= htmlspecialchars($grup['nama']) ?></div>
                </div>
            </div>
            <button id="btnCloseThread" onclick="doCloseThread()" style="display:none; background:red;">Tutup Topik</button>
        </div>

        <div id="msgBox" class="messages">
            <p style="text-align:center; color:gray; margin-top:50px;">Pilih topik di sebelah kiri untuk mulai chat.</p>
        </div>

        <div id="inputBox" class="input-area" style="display:none;">
            <textarea id="txtMsg" rows="1" placeholder="Ketik pesan..."></textarea>
            <button onclick="sendMsg()">Kirim</button>
        </div>

        <div id="closedAlert" style="display:none; padding:15px; background:#ddd; color:red; text-align:center; font-weight:bold;">Thread Ditutup</div>
    </div>
</div>

<div id="modalCreate" class="modal">
    <div class="modal-box">
        <h3>Buat Topik Diskusi Baru</h3>
        <p>Masukkan pesan pertama untuk memulai topik:</p>
        <textarea id="newTopicMsg" rows="2" placeholder="Ketik pesan pertama..." style="width:100%; padding:10px; 
            box-sizing:border-box; margin-bottom:10px; border-radius: 5px; border: 1px solid var(--border-color); 
            background: var(--input-bg); color: var(--text-color); resize: none; overflow: hidden; 
            min-height: 50px; max-height: 150px; font-family: inherit; line-height: 1.5;"></textarea>
        <div style="text-align:right; margin-top: 10px;">
            <button onclick="createThread()">Buat</button>
            <button onclick="tutupModalBaru()" class="btn-danger">Batal</button>
        </div>
    </div>
</div>

<script>

var idgrup = <?= $idgrup ?>;
var activeThread = 0; // Menyimpan ID thread yang sedang dibuka 
var interval = null;  // Menyimpan ID interval untuk update chat otomatis
var BACKEND_URL = "../../controllers/chat/chats_process.php";

// Inisialisasi awal saat halaman selesai di-load
$(document).ready(function() {
    loadThreads();
    setInterval(loadThreads, 5000); // Update daftar topik kiri tiap 5 detik

    // Mengatur tinggi otomatis textarea sesuai input
    $('#txtMsg').on('input', function () {
        var $el = $(this); 
        
        $el.css('height', 'auto'); 
        
        var tinggiScroll = $el.prop('scrollHeight');
        $el.css('height', tinggiScroll + 'px'); 
        
        if (tinggiScroll > 120) {
            $el.css('overflow-y', 'auto');
        } else {
            $el.css('overflow-y', 'hidden');
        }
    });

    // Deteksi Enter / Shift+Enter
    $("#txtMsg").keydown(function(event) {
        if (event.which == 13 && !event.shiftKey) {
            event.preventDefault(); // Cegah menambah baris kosong di input jika hanya klik enter saja
            sendMsg();
        }
    });

    // Mengatur tinggi otomatis textarea Topik Baru sesuai input
    $('#newTopicMsg').on('input', function () {
        this.style.height = 'auto'; 
        this.style.height = (this.scrollHeight) + 'px'; 
        
        // Memunculkan scrollbar vertikal jika tinggi melebihi max-height (150px)
        if (this.scrollHeight > 150) {
            this.style.overflowY = 'auto';
        } else {
            this.style.overflowY = 'hidden';
        }
    });
});

// Fungsi AJAX
// Mengambil daftar topik diskusi dari server
function loadThreads() {
    var dataDikirim = {
        action: "load_threads",
        idgrup: idgrup,
        current: activeThread,
        nocache: new Date().getTime() // Hindari browser membaca dari cache lama
    };

    $.get(BACKEND_URL, dataDikirim, function(response) {
        $("#threadList").html(response.html);
    }, "json");
}

// Membuka ruang chat spesifik saat topik diklik
function openThread(id) {
    activeThread = id;
    $("body").addClass("in-chat"); // Trigger UI khusus mobile

    $("#msgBox").html('<p style="text-align:center; padding:20px;">Memuat percakapan...</p>');
    
    // Hentikan timer chat sebelumnya agar tidak tumpang tindih
    if (interval != null) {
        clearInterval(interval);
    }

    // Load chat (true = otomatis scroll ke bawah jika pertama kali buka)
    loadChats(true); 

    // Update pesan masuk setiap 2 detik
    interval = setInterval(function() {
        loadChats(false); 
    }, 2000); 
}

// Load pesan terbaru dari database
function loadChats(forceScroll) {
    if (activeThread == 0) return;

    var dataDikirim = {
        action: "load_chats",
        idthread: activeThread,
        nocache: new Date().getTime()
    };
    
    $.get(BACKEND_URL, dataDikirim, function(response) {
        $("#chatTitle").text(response.judul);
        
        // Lock posisi scroll saat user membaca chat lama
        var kotakPesan = $("#msgBox");
        var posisiScrollSaatIni = kotakPesan.scrollTop() + kotakPesan.innerHeight();
        var tinggiTotal = kotakPesan.prop('scrollHeight');
        var sudahDiBawah = (tinggiTotal - posisiScrollSaatIni <= 50);

        kotakPesan.html(response.html);

        // Render UI Input/Tombol sesuai status topik
        if (response.is_closed == true) {
            $("#inputBox").hide(); 
            $("#closedAlert").show(); 
            $("#btnCloseThread").hide();
        } else {
            $("#inputBox").show(); 
            $("#closedAlert").hide();
            if (response.is_owner == true) {
                $("#btnCloseThread").show();
            } else {
                $("#btnCloseThread").hide();
            }
        }

        // Turunkan scroll hanya jika diperintah, atau user memang sudah di bawah
        if (forceScroll == true || sudahDiBawah == true) {
            scrollToBottom();
        }

    }, "json");
}

// Mengirim pesan yang diketik user
function sendMsg() {
    var pesan = $("#txtMsg").val();
    
    if (pesan.trim() == "") return;
    
    var dataDikirim = {
        action: "send_chat",
        idthread: activeThread,
        isi: pesan
    };

    $.post(BACKEND_URL, dataDikirim, function(response) {
        if (response.status == 'success') {
            $("#txtMsg").val(""); 
            
            // Kembalikan tinggi textarea menjadi satu baris setelah kirim pesan
            $("#txtMsg").css({
                "height": "auto", 
                "overflow-y": "hidden"
            });
            
            loadChats(true);      
        } else {
            alert(response.msg);
        }
    }, "json");
}

// Menutup sebuah topik diskusi
function doCloseThread() {
    var konfirmasi = confirm("Tutup topik ini?");

    if (konfirmasi == true) {
        var dataDikirim = {
            action: "close_thread",
            idthread: activeThread
        };

        $.post(BACKEND_URL, dataDikirim, function(response) {
            if (response.status == 'success') {
                location.reload(); // Reload seluruh tampilan UI
            } else {
                alert(response.msg);
            }
        }, "json");
    }
}

// Membuat topik (thread) baru
function createThread() {
    var pesan = $("#newTopicMsg").val();
    
    if (pesan == "") {
        alert("Pesan tidak boleh kosong"); 
        return; 
    }
    
    var dataDikirim = {
        action: "create_thread",
        idgrup: idgrup,
        isi: pesan
    };

    $.post(BACKEND_URL, dataDikirim, function(response) {
        if (response.status == 'success') {
            tutupModalBaru();          
            $("#newTopicMsg").val(""); 
            
            // Kembalikan tinggi textarea ke ukuran semula
            $("#newTopicMsg").css({
                "height": "auto", 
                "overflow-y": "hidden"
            });
            
            loadThreads();             
        } else {
            alert(response.msg);
        }
    }, "json");
}

// Function UI / Tampilan
// Mengarahkan tampilan chat secara otomatis ke chat terbaru.
function scrollToBottom() {
    var kotakPesan = $("#msgBox");
    var tinggiTotal = kotakPesan.prop("scrollHeight");
    kotakPesan.scrollTop(tinggiTotal);
}

// Keluar dari area chat (Khusus resolusi mobile)
function closeChat() {
    $("body").removeClass("in-chat"); 
    activeThread = 0;
    if (interval != null) {
        clearInterval(interval);
    }
}

// Kontrol visibilitas modal
function bukaModalBaru() {
    $("#modalCreate").css("display", "flex");
}

function tutupModalBaru() {
    $("#modalCreate").hide();
}
</script>

</body>
</html>