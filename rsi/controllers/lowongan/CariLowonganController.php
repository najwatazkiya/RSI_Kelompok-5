<?php
require_once "models/Lowongan.php";

class CariLowonganController {

    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }

    public function index() {

        $lowongan = new Lowongan($this->conn);
        $keyword = $_GET['keyword'] ?? '';

        if (!empty($keyword)) {
            $data = $lowongan->search($keyword);
        } else {
            $data = $lowongan->getAll();
        }

        $lowongan = $data;

        include "views/lowongan/cari.php";
    }
}
