<?php
require_once("parent.php");

class Chat extends Parents {
    public function __construct() {
        parent::__construct();
    }

    public function getChats($idthread) {
        $sql = "
            SELECT c.*, 
                   COALESCE(m.nama, d.nama) AS nama_pengirim
            FROM chat c
            JOIN akun a ON c.username_pembuat = a.username
            LEFT JOIN mahasiswa m ON a.nrp_mahasiswa = m.nrp
            LEFT JOIN dosen d ON a.npk_dosen = d.npk
            WHERE c.idthread = ?
            ORDER BY c.tanggal_pembuatan ASC
        ";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $idthread);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function sendChat($idthread, $username, $isi) {
        $tanggal = date('Y-m-d H:i:s');
        $sql = "INSERT INTO chat (idthread, username_pembuat, isi, tanggal_pembuatan) VALUES (?, ?, ?, ?)";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("isss", $idthread, $username, $isi, $tanggal);
        return $stmt->execute();
    }
}
?>