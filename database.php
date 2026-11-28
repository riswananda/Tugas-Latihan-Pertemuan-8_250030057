<?php
class database {
    protected $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "web_db");
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }
}
?>