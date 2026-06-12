<?php
// File: class/Dosen.php
require_once("parent.php");

class Dosen extends Parents {
    public function __construct(){
        parent::__construct();
    }

    public function getAllDosen($limit, $offset) {
        $sql = "SELECT * FROM dosen LIMIT ?, ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ii", $offset, $limit);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getTotalDosen() {
        $sql = "SELECT COUNT(*) AS total FROM dosen";
        $result = $this->mysqli->query($sql);
        $row = $result->fetch_assoc();
        return $row['total'];
    }

    public function cekNpk($npk) {
        $sql = "SELECT npk FROM dosen WHERE npk = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $npk);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res->num_rows > 0;
    }

    public function getDosenByNpk($npk) {
        $sql = "SELECT * FROM dosen WHERE npk = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $npk);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambahDosen($npk, $nama, $ext) {
        $sql = "INSERT INTO dosen (npk, nama, foto_extension) VALUES (?, ?, ?)";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("sss", $npk, $nama, $ext);
        return $stmt->execute();
    }

    public function updateDosen($npk, $nama, $ext) {
        $sql = "UPDATE dosen SET nama = ?, foto_extension = ? WHERE npk = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("sss", $nama, $ext, $npk);
        return $stmt->execute();
    }

    public function hapusDosen($npk) {
        $sql = "DELETE FROM dosen WHERE npk = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $npk);
        return $stmt->execute();
    }
}
?>