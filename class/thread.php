<?php
require_once("parent.php");

class Thread extends Parents {
    public function __construct() {
        parent::__construct();
    }

    public function createThread($idgrup, $username, $isi_pertama) {
        $tanggal = date('Y-m-d H:i:s');

        $sqlThread = "INSERT INTO thread (idgrup, username_pembuat, tanggal_pembuatan, status) VALUES (?, ?, ?, 'Open')";
        $stmt = $this->mysqli->prepare($sqlThread);
        $stmt->bind_param("iss", $idgrup, $username, $tanggal);
        
        if ($stmt->execute()) {
            $new_idthread = $this->mysqli->insert_id; 
            $sqlChat = "INSERT INTO chat (idthread, username_pembuat, isi, tanggal_pembuatan) VALUES (?, ?, ?, ?)";
            $stmtChat = $this->mysqli->prepare($sqlChat);
            $stmtChat->bind_param("isss", $new_idthread, $username, $isi_pertama, $tanggal);
            return $stmtChat->execute();
        }
        return false;
    }

    public function getThreads($idgrup) {
        $sql = "
            SELECT t.*, 
                   COALESCE(m.nama, d.nama) AS nama_pembuat,
                   (SELECT c.isi FROM chat c WHERE c.idthread = t.idthread ORDER BY c.idchat ASC LIMIT 1) AS judul_topik
            FROM thread t
            LEFT JOIN akun a ON t.username_pembuat = a.username
            LEFT JOIN mahasiswa m ON a.nrp_mahasiswa = m.nrp
            LEFT JOIN dosen d ON a.npk_dosen = d.npk
            WHERE t.idgrup = ?
            ORDER BY t.status DESC, t.tanggal_pembuatan DESC
        ";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getThreadInfo($idthread) {
        $sql = "
            SELECT t.*,
                   (SELECT c.isi FROM chat c WHERE c.idthread = t.idthread ORDER BY c.idchat ASC LIMIT 1) AS judul_topik
            FROM thread t 
            WHERE t.idthread = ?
        ";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $idthread);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function closeThread($idthread, $username_requester) {
        $cek = $this->getThreadInfo($idthread);
        if ($cek && $cek['username_pembuat'] == $username_requester) {
            $sql = "UPDATE thread SET status = 'Close' WHERE idthread = ?";
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param("i", $idthread);
            return $stmt->execute();
        }
        return false;
    }
}
?>