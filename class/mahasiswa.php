<?php
require_once("parent.php");

class Mahasiswa extends Parents {
    public function __construct(){
        parent::__construct();
    }

    public function getAllMahasiswa($limit, $offset) {
        $sql = "SELECT * FROM mahasiswa LIMIT ?, ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ii", $offset, $limit);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getTotalMahasiswa() {
        $sql = "SELECT COUNT(*) AS total FROM mahasiswa";
        $result = $this->mysqli->query($sql);
        $row = $result->fetch_assoc();
        return $row['total'];
    }

    public function cekNrp($nrp) {
        $sql = "SELECT nrp FROM mahasiswa WHERE nrp = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $nrp);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function getMahasiswaByNrp($nrp) {
        $sql = "SELECT * FROM mahasiswa WHERE nrp = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $nrp);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambahMahasiswa($nrp, $nama, $gender, $tgl, $angkatan, $ext) {
        $sql = "INSERT INTO mahasiswa (nrp, nama, gender, tanggal_lahir, angkatan, foto_extention) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ssssss", $nrp, $nama, $gender, $tgl, $angkatan, $ext);
        return $stmt->execute();
    }

    public function updateMahasiswa($nrp, $nama, $gender, $tgl, $angkatan, $ext, $nrp_lama) {
        $sql = "UPDATE mahasiswa SET nrp=?, nama=?, gender=?, tanggal_lahir=?, angkatan=?, foto_extention=? WHERE nrp=?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("sssssss", $nrp, $nama, $gender, $tgl, $angkatan, $ext, $nrp_lama);
        return $stmt->execute();
    }

    public function hapusMahasiswa($nrp) {
        $sql = "DELETE FROM mahasiswa WHERE nrp = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $nrp);
        return $stmt->execute();
    }

    public function getNamaByNrp($nrp) {
        $sql = "SELECT nama FROM mahasiswa WHERE nrp = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $nrp);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        return $res ? $res['nama'] : null;
    }
}
?>