<?php
require_once(__DIR__ . "/../config/data.php");

class Parents {
    protected $mysqli;

    public function __construct(){
        $this->mysqli = new mysqli(SERVER_NAME, USER_NAME, PASSWORD, DB_NAME);
        
        // error handling
        if ($this->mysqli->connect_errno) {
            die("Gagal connect ke database: " . $this->mysqli->connect_error);
        }
    }

    public function __destruct(){
        $this->mysqli->close();
    }
}
?>