<?php
require_once("parent.php");

class Event extends Parents {
    public function __construct() {
        parent::__construct();
    }

    public function getEventsByGrup($idgrup) {
        $sql = "SELECT * FROM event WHERE idgrup = ? ORDER BY tanggal DESC";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getEventById($idevent, $idgrup) {
        $sql = "SELECT * FROM event WHERE idevent = ? AND idgrup = ?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("ii", $idevent, $idgrup);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function addEvent($idgrup, $judul, $slug, $jenis, $tanggal, $keterangan) {
        $sql = "INSERT INTO event (idgrup, judul, `judul-slug`, jenis, tanggal, keterangan, poster_extension) VALUES (?, ?, ?, ?, ?, ?, '')";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("isssss", $idgrup, $judul, $slug, $jenis, $tanggal, $keterangan);
        if ($stmt->execute()) {
            return $this->mysqli->insert_id;
        }
        return false;
    }

    public function updateEvent($idevent, $idgrup, $judul, $slug, $jenis, $tanggal, $keterangan) {
        $sql = "UPDATE event SET judul=?, `judul-slug`=?, jenis=?, tanggal=?, keterangan=? WHERE idevent=? AND idgrup=?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("sssssii", $judul, $slug, $jenis, $tanggal, $keterangan, $idevent, $idgrup);
        return $stmt->execute();
    }

    public function updatePoster($idevent, $ext) {
        $sql = "UPDATE event SET poster_extension=? WHERE idevent=?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("si", $ext, $idevent);
        return $stmt->execute();
    }

    public function deleteEvent($idevent) {
        $sql = "DELETE FROM event WHERE idevent=?";
        $stmt = $this->mysqli->prepare($sql);
        $stmt->bind_param("i", $idevent);
        return $stmt->execute();
    }
}
?>