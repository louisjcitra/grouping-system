<?php
session_start();
require_once(__DIR__ . "/../../class/grup.php");

// Memastikan user tidak hanya sekadar login, melainkan juga memiliki identitas NPK Dosen
// mencegah role lain (mahasiswa & admin) mengakses halaman ini dengan memanipulasi URL
if (!isset($_SESSION['username']) || empty($_SESSION['npk_dosen']) || !isset($_GET['idgrup']) || !is_numeric($_GET['idgrup'])) {
    header("Location: ../dashboard/homedosen.php");
    exit;
}

$idgrup = (int)$_GET['idgrup'];
$username_login = $_SESSION['username'];

$grupObj = new Grup();
$res_grup = $grupObj->getGrupById($idgrup);

$is_creator = ($res_grup['username_pembuat'] == $username_login);
$is_member  = $grupObj->cekMember($idgrup, $username_login);

// Izinkan masuk jika dia pembuat ATAU jika dia terdaftar sebagai member
if (!$res_grup || (!$is_creator && !$is_member)) {
    die("Akses ditolak.");
}
$nama_grup = $res_grup['nama']; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Grup: <?= htmlspecialchars($nama_grup) ?></title>
    <script src="../../assets/jquery/jquery-3.7.1.js"></script>
    <style>

        /* Adaptasi tema secara otomatis (dark / light mode) */
        :root {
            --bg-color: #ffffff;    
            --text-color: #000000;    
            --border-color: #cccccc;    
            --box-bg: #f9f9f9;         
            --input-bg: #ffffff;              
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg-color: #121212;   
                --text-color: #e0e0e0; 
                --border-color: #444444;
                --box-bg: #1e1e1e;     
                --input-bg: #2a2a2a;   
            }
        }

        body {
            font-family: sans-serif;
            margin: 20px;
            background-color: var(--bg-color);
            color: var(--text-color);
        }

        .btn-add, .btn-delete, .btn-edit-event, .btn-delete-event {
            display: inline-block;
            padding: 6px 12px;
            text-decoration: none !important;
            font-size: 13px;
            text-align: center;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin: 2px;
        }

        .btn-add {
            background-color: #28a745;
            color: white !important;
        }
        .btn-add:hover {
            background-color: #218838;
        }

        .btn-edit-event {
            background-color: #ffc107;
            color: black !important;
        }
        .btn-edit-event:hover {
            background-color: #e0a800;
        }

        .btn-delete, .btn-delete-event {
            background-color: #dc3545;
            color: white !important;
        }
        .btn-delete:hover, .btn-delete-event:hover {
            background-color: #c82333;
        }

        #btn-cancel-form { 
            background-color: #dc3545; 
            color: white; 
            border: none;
            transition: background-color 0.3s ease;
        }
        #btn-cancel-form:hover {
            background-color: #c82333; 
        }
        
        a { color: green; text-decoration: none; text-align: center; }

        .tabs { margin-bottom: 15px; }
        
        .tabs button {
            background: var(--box-bg);
            color: var(--text-color);
            border: 1px solid var(--border-color);
            border-bottom: none;
            padding: 10px 20px;
            margin-right: 5px;
        }

        .active-tab {
            background: var(--bg-color) !important; 
            font-weight: bold;
            border-bottom: 1px solid var(--bg-color) !important;
            position: relative;
            top: 1px;
        }

        .tab-content {
            border: 1px solid var(--border-color);
            padding: 20px;
            display: none;
        }

        #form-event-container {
            background: var(--box-bg);
            padding: 15px;
            border: 1px solid var(--border-color);
            margin-bottom: 20px;
            display: none;
        }

        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }

        input, select, textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box; 
            border: 1px solid var(--border-color);
            background: var(--input-bg);
            color: var(--text-color);
        }

        /* 5. TABEL */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        
        th, td {
            border: 1px solid var(--border-color);
            padding: 10px;
            text-align: left;
        }

        th { background-color: var(--box-bg); }

        button { padding: 10px 15px; border: none; font-weight: bold; }
        
        .btn-green { background: #4CAF50; color: white; }
        
        #btn-show-form { background: var(--box-bg); border: 1px solid var(--border-color); color: var(--text-color); margin-bottom: 10px;}

        /* layout untuk mobile */
        @media screen and (max-width: 768px) {
            .tabs button { width: 100%; display: block; border: 1px solid var(--border-color); margin-bottom: 5px;}
            
            table, thead, tbody, th, td, tr { display: block; }
            thead tr { position: absolute; top: -9999px; left: -9999px; }
            
            tr { margin-bottom: 15px; border: 1px solid var(--border-color); padding: 10px; }
            td { border: none; border-bottom: 1px solid var(--border-color); position: relative; padding-left: 50%; text-align: right; }
            
            td::before { 
                position: absolute; left: 10px; width: 45%; text-align: left; font-weight: bold; 
                content: attr(data-label); 
            }
        }
    </style>
</head>
<body>

    <h1>Detail Grup: <?= htmlspecialchars($nama_grup) ?></h1>
    <p><a href="../dashboard/homedosen.php">← Kembali ke Dashboard</a></p>

    <div class="tabs">
        <button class="tab-link active-tab" data-target="member" style="cursor: pointer;">Daftar Member</button>
        <button class="tab-link" data-target="event" style="cursor: pointer;">Daftar Event</button>
    </div>

    <div id="member" class="tab-content" style="display: block;">
        <h2>Daftar Member</h2>
        <table>
            <thead>
                <tr>
                    <th>ID Pengguna (NRP/NPK)</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <?php if ($is_creator): ?>
                        <th>Aksi</th>
                    <?php else: ?>
                        <th>Status</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody id="member-table-body"></tbody>
        </table>
        <?php if ($is_creator): ?>
            <hr>
            <h3>Tambah Member Baru</h3>
            <input type="text" id="search-keyword" placeholder="Cari NRP, NPK, atau Nama...">
            <button id="btn-search" style="cursor: pointer;">Cari</button> 
            <button id="btn-reset" style="cursor: pointer;">Reset</button>
            <div id="search-results" style="margin-top: 10px;"></div>
        <?php endif; ?>
    </div>

    <div id="event" class="tab-content">
        <h2>Daftar Event</h2>
        <?php if ($is_creator): ?>
            <button id="btn-show-form" type="button" style="margin-bottom:10px;">+ Buat Event Baru</button>

            <div id="form-event-container" style="display: none;">
                <h3 id="form-title">Buat Event Baru</h3>
                <form id="form-event" enctype="multipart/form-data">
                    <input type="hidden" name="idevent" id="event_id">
                    <input type="hidden" name="ajax_action" value="save_event">
                    
                    <div class="form-group">
                        <label>Judul Event</label>
                        <input type="text" name="judul" id="event_judul" required maxlength="45" placeholder="Contoh: Intro to Laravel 11 & React">
                    </div>
                    
                    <div class="form-group">
                        <label>Judul Slug</label>
                        <input type="text" name="judul_slug" id="event_judul_slug" maxlength="45" placeholder="Contoh: intro-laravel-react">
                    </div>
                    
                    <div class="form-group">
                        <label>Jenis Event</label>
                        <select name="jenis" id="event_jenis">
                            <option value="Publik">Publik</option>
                            <option value="Privat">Privat</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Tanggal & Waktu</label>
                        <input type="datetime-local" name="tanggal" id="event_tanggal" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" id="event_keterangan" rows="3" placeholder="Contoh: Sesi pengenalan cara integrasi Laravel 11 sebagai backend API..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Poster (Gambar)</label>
                        <input type="file" name="poster" id="event_poster" accept="image/*">
                        <small style="color:gray;">*Upload file baru untuk mengganti poster lama.</small>
                    </div>
                    
                    <button type="submit" class="btn-green">Simpan</button>
                    <button type="button" id="btn-cancel-form">Batal</button>
                </form>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <?php if ($is_creator): ?>
                        <th>Judul</th>
                        <th>Slug</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Jenis</th>
                        <th>Poster</th>
                        <th>Ubah</th>
                        <th>Hapus</th>
                    <?php else: ?>
                        <th>Tanggal</th>
                        <th>Event</th>
                        <th>Jenis</th>
                        <th>Keterangan</th>
                        <th>Poster</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody id="event-table-body"></tbody>
        </table>
    </div>

    <script>
        $(document).ready(function() {
            var idgrup = <?= $idgrup ?>;
            var processUrl = "../../controllers/grup/detil_grup_process.php?idgrup=" + idgrup; 

            function loadMemberTable() {
                $("#member-table-body").html("<tr><td colspan='4'>Sedang memuat...</td></tr>");
                $.get(processUrl + "&ajax_load_table=1", function(d){ 
                    $("#member-table-body").html(d); 
                });
            }
            
            function loadCandidates(k="") {
                $("#search-results").html("Sedang memuat...");
                $.get(processUrl + "&ajax_search=1&keyword="+k, function(d){ 
                    $("#search-results").html(d); 
                });
            }
            
            function loadEvents() {
                $("#event-table-body").html("<tr><td colspan='8'>Sedang memuat...</td></tr>");
                $.get(processUrl + "&ajax_load_events=1", function(d){ 
                    $("#event-table-body").html(d); 
                });
            }

            // Inisialisasi awal pemanggilan data saat halaman pertama kali di-load
            loadMemberTable();
            loadCandidates("");
            loadEvents(); 

            // Menyembunyikan panel non-aktif dan mengaktifkan target pilihan
            $(".tab-link").on("click", function() {
                var targetId = $(this).data("target");
                $(".tab-content").hide(); 
                $(".tab-link").removeClass("active-tab");
                $("#" + targetId).show(); 
                $(this).addClass("active-tab");
            });

            // Filter Pencarian Calon Member
            $("#btn-search").on("click", function() { 
                var keyword = $("#search-keyword").val();
                loadCandidates(keyword); 
            });
            $("#btn-reset").on("click", function(){ 
                $("#search-keyword").val(""); 
                loadCandidates(""); 
            });

            $(document).on("click", ".btn-add", function(e) {
                e.preventDefault();
                var user = $(this).data("user");
                if(confirm("Tambahkan member ini?")) {
                    $.post(processUrl, {ajax_action:"add_member", username: user}, function(res){
                        alert(res.msg); 
                        if(res.status=='success'){ loadMemberTable(); loadCandidates($("#search-keyword").val()); }
                    }, "json");
                }
            });

            $(document).on("click", ".btn-delete", function(e) {
                e.preventDefault();
                var user = $(this).data("user");
                if(confirm("Hapus member ini?")) {
                    $.post(processUrl, {ajax_action:"delete_member", username: user}, function(res){
                        alert(res.msg); 
                        if(res.status=='success'){ loadMemberTable(); loadCandidates($("#search-keyword").val()); }
                    }, "json");
                }
            });

            $("#btn-show-form").on("click", function() {
                $("#form-event-container").show(); 
                $("#form-title").text("Buat Event Baru");
                $("#form-event")[0].reset();
                $("#event_id").val(""); 
            });

            $("#btn-cancel-form").on("click", function() {
                $("#form-event-container").hide(); 
            });

            $("#form-event").on("submit", function(e) {
                e.preventDefault();
                var formData = new FormData(this); 
                $.ajax({
                    url: processUrl,
                    type: "POST",
                    data: formData,
                    contentType: false, processData: false, dataType: 'json',
                    success: function(res) {
                        alert(res.msg);
                        if(res.status === 'success') { 
                            $("#form-event-container").hide();
                            loadEvents(); 
                        }
                    },
                    error: function() { alert("Gagal mengirim data."); }
                });
            });

            $(document).on("click", ".btn-edit-event", function(e) {
                e.preventDefault();
                var idevent = $(this).data("id");
                $.get(processUrl + "&ajax_get_event="+idevent, function(data) {
                    $("#form-event-container").show();
                    $("#form-title").text("Ubah Event");
                    $("#event_id").val(data.idevent);
                    $("#event_judul").val(data.judul);
                    $("#event_judul_slug").val(data['judul-slug']);
                    $("#event_jenis").val(data.jenis);
                    $("#event_tanggal").val(data.tanggal);
                    $("#event_keterangan").val(data.keterangan);
                    $("#event_poster").val(""); 
                }, "json");
            });

            $(document).on("click", ".btn-delete-event", function(e) {
                e.preventDefault();
                var idevent = $(this).data("id");
                if(confirm("Yakin ingin menghapus event ini?")) {
                    $.post(processUrl, {ajax_action: "delete_event", idevent: idevent}, function(res) {
                        alert(res.msg); 
                        if(res.status === 'success') loadEvents();
                    }, "json");
                }
            });

        });
    </script>
</body>
</html>