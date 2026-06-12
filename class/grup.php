<?php
require_once("parent.php");

class Grup extends Parents {
    public function __construct() {
        parent::__construct();
    }
    
    public function getGrupByDosen($username_pembuat) {
        $sql = "SELECT g.idgrup, g.nama, g.jenis, g.kode_pendaftaran, g.deskripsi, g.username_pembuat, 
                       COUNT(mg.username) AS total_member
                FROM grup g
                LEFT JOIN member_grup mg ON g.idgrup = mg.idgrup
                WHERE g.username_pembuat = ? 
                   OR g.idgrup IN (SELECT idgrup FROM member_grup WHERE username = ?)
                GROUP BY g.idgrup
                ORDER BY g.tanggal_pembentukan DESC";
        
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ss", $username_pembuat, $username_pembuat);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function cekMember($idgrup, $username) {
        $sql = "SELECT username FROM member_grup WHERE idgrup = ? AND username = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("is", $idgrup, $username);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function hapusGrup($idgrup, $username_pembuat) {
        $sql = "DELETE FROM grup WHERE idgrup = ? AND username_pembuat = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("is", $idgrup, $username_pembuat);
        return $stmt->execute();
    }

    public function addMember($idgrup, $username) {
        $sql = "INSERT IGNORE INTO member_grup (idgrup, username) VALUES (?, ?)";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("is", $idgrup, $username);
        $stmt->execute();
        return $this->mysqli->affected_rows; 
    }

    public function deleteMember($idgrup, $username) {
        $sql = "DELETE FROM member_grup WHERE idgrup = ? AND username = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("is", $idgrup, $username);
        return $stmt->execute();
    }

    public function getMembers($idgrup) {
        $sql = "
            (SELECT g.username_pembuat as username, a.nrp_mahasiswa, a.npk_dosen, COALESCE(m.nama, d.nama) AS nama_lengkap, 'owner' as status_anggota
             FROM grup g JOIN akun a ON g.username_pembuat = a.username
             LEFT JOIN mahasiswa m ON a.nrp_mahasiswa = m.nrp LEFT JOIN dosen d ON a.npk_dosen = d.npk
             WHERE g.idgrup = ?)
            UNION
            (SELECT mg.username, a.nrp_mahasiswa, a.npk_dosen, COALESCE(m.nama, d.nama) AS nama_lengkap, 'member' as status_anggota
             FROM member_grup mg JOIN akun a ON mg.username = a.username
             LEFT JOIN mahasiswa m ON a.nrp_mahasiswa = m.nrp LEFT JOIN dosen d ON a.npk_dosen = d.npk
             WHERE mg.idgrup = ? AND mg.username != (SELECT username_pembuat FROM grup WHERE idgrup = ?))
            ORDER BY status_anggota DESC, nama_lengkap ASC
        ";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("iii", $idgrup, $idgrup, $idgrup);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function searchCandidates($keyword, $idgrup, $excludeUser) {
        $search_term = "%" . $keyword . "%";
        $sql = "
            (SELECT a.username, m.nrp AS id_unik, m.nama, 'Mahasiswa' AS role
             FROM mahasiswa m JOIN akun a ON m.nrp = a.nrp_mahasiswa
             WHERE (m.nrp LIKE ? OR m.nama LIKE ?)
             AND a.username NOT IN (SELECT username FROM member_grup WHERE idgrup = ?))
            UNION
            (SELECT a.username, d.npk AS id_unik, d.nama, 'Dosen' AS role
             FROM dosen d JOIN akun a ON d.npk = a.npk_dosen
             WHERE (d.npk LIKE ? OR d.nama LIKE ?)
             AND a.username NOT IN (SELECT username FROM member_grup WHERE idgrup = ?)
             AND a.username != ?)
            ORDER BY nama ASC LIMIT 20
        ";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ssissss", $search_term, $search_term, $idgrup, $search_term, $search_term, $idgrup, $excludeUser);
        $stmt->execute();
        return $stmt->get_result();
    }

    private function generateKodePendaftaran() {
        $length = 8;
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        
        do {
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $characters[rand(0, strlen($characters) - 1)];
            }
            $sql = "SELECT kode_pendaftaran FROM grup WHERE kode_pendaftaran = ?";
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param("s", $code);
            $stmt->execute();
            $stmt->store_result();
            $is_exist = $stmt->num_rows > 0;
            $stmt->close();

        } while ($is_exist);
        return $code;
    }

    public function tambahGrup($username_pembuat, $nama, $deskripsi, $jenis) {
        $kode = $this->generateKodePendaftaran();
        $tanggal = date('Y-m-d H:i:s');

        $sql = "INSERT INTO grup (username_pembuat, nama, deskripsi, tanggal_pembentukan, jenis, kode_pendaftaran) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ssssss", $username_pembuat, $nama, $deskripsi, $tanggal, $jenis, $kode);
        
        if ($stmt->execute()) {
            return $this->mysqli->insert_id;
        } else {
            return false;
        }
    }

    public function getGrupById($idgrup) {
        $sql = "SELECT * FROM grup WHERE idgrup = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateGrup($idgrup, $username_pembuat, $nama, $deskripsi, $jenis) {
        $sql = "UPDATE grup SET nama = ?, jenis = ?, deskripsi = ? WHERE idgrup = ? AND username_pembuat = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("sssis", $nama, $jenis, $deskripsi, $idgrup, $username_pembuat);
        return $stmt->execute();
    }

    public function joinGrupByKode($kode, $username) {
        $sql = "SELECT idgrup, nama FROM grup WHERE kode_pendaftaran = ? AND jenis = 'Publik'";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $kode);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$res) {
            return ['status' => 'error', 'msg' => 'Kode tidak valid atau grup bukan Publik.'];
        }

        $idgrup = $res['idgrup'];
        $nama_grup = $res['nama'];

        $sqlInsert = "INSERT IGNORE INTO member_grup (idgrup, username) VALUES (?, ?)";
        $stmtInsert = $this->mysqli->prepare($sqlInsert);
        $stmtInsert->bind_param("is", $idgrup, $username);
        
        if ($stmtInsert->execute()) {
            if ($this->mysqli->affected_rows > 0) {
                return ['status' => 'success', 'msg' => "Berhasil bergabung ke grup $nama_grup!"];
            } else {
                return ['status' => 'error', 'msg' => "Anda sudah menjadi member grup $nama_grup."];
            }
        }
        return ['status' => 'error', 'msg' => "Database Error: " . $this->mysqli->error];
    }

    public function leaveGrup($idgrup, $username) {
        $sql = "DELETE FROM member_grup WHERE idgrup = ? AND username = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("is", $idgrup, $username);
        return $stmt->execute();
    }

    public function getJoinedGroups($username) {
        $sql = "SELECT g.idgrup, g.nama, g.deskripsi
                FROM grup g
                JOIN member_grup mg ON g.idgrup = mg.idgrup
                WHERE mg.username = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getAvailableGroups($username) {
        $sql = "SELECT g.idgrup, g.nama, g.deskripsi, g.username_pembuat
                FROM grup g
                LEFT JOIN member_grup mg ON g.idgrup = mg.idgrup AND mg.username = ?
                WHERE g.jenis = 'Publik' AND mg.username IS NULL
                ORDER BY g.tanggal_pembentukan DESC";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getGroupEvents($idgrup) {
        $sql = "SELECT * FROM event WHERE idgrup = ? ORDER BY tanggal DESC";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>