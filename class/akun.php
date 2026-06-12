<?php
// File: Akun.php
require_once("parent.php");

class Akun extends Parents {
    public function __construct(){
        parent::__construct();
    }

    public function getAkunByUsername($username){
        $sql = "SELECT username, password, isadmin, nrp_mahasiswa, npk_dosen FROM akun WHERE username = ?";
        
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $username);
        
        $stmt->execute();
        $res = $stmt->get_result();

        return $res;
    }

    public function tambahAkunDosen($username, $password, $npk) {
        // Hash password sebelum disimpan
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO akun (username, password, npk_dosen, isadmin) VALUES (?, ?, ?, 0)";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("sss", $username, $hash, $npk);
        return $stmt->execute();
    }

    public function hapusAkunDosen($npk) {
        $sql = "DELETE FROM akun WHERE npk_dosen = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $npk);
        return $stmt->execute();
    }

    public function tambahAkunMahasiswa($username, $password, $nrp) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO akun (username, password, nrp_mahasiswa, isadmin) VALUES (?, ?, ?, 0)";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("sss", $username, $hash, $nrp);
        return $stmt->execute();
    }

    public function updateAkunMahasiswa($username_baru, $nrp_baru, $nrp_lama) {
        $sql = "UPDATE akun SET username=?, nrp_mahasiswa=? WHERE nrp_mahasiswa=?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("sss", $username_baru, $nrp_baru, $nrp_lama);
        return $stmt->execute();
    }

    public function hapusAkunMahasiswa($nrp) {
        $sql = "DELETE FROM akun WHERE nrp_mahasiswa = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $nrp);
        return $stmt->execute();
    }

    public function getAkunByNrp($nrp) {
        $sql = "SELECT username FROM akun WHERE nrp_mahasiswa = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $nrp);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function getAkunByNpk($npk) {
        $sql = "SELECT username FROM akun WHERE npk_dosen = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $npk);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateAkunDosen($username_baru, $npk) {
        $sql = "UPDATE akun SET username=? WHERE npk_dosen=?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ss", $username_baru, $npk);
        return $stmt->execute();
    }

    public function cekUsername($username) {
        $sql = "SELECT username FROM akun WHERE username = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function updatePassword($username, $password_baru) {
        $hash_baru = password_hash($password_baru, PASSWORD_DEFAULT);
        
        $sql = "UPDATE akun SET password = ? WHERE username = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ss", $hash_baru, $username);
        
        return $stmt->execute();
    }
}
?>