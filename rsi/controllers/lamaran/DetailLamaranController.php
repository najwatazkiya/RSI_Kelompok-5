<?php
require_once "models/Lamaran.php";
require_once "models/Lowongan.php";

class DetailLamaranController {

    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }

    public function index() {
        $lamaranModel = new Lamaran();
        $data = $lamaranModel->getById($_GET['id']);

        $lowModel = new Lowongan($this->conn);
        $low = $lowModel->getById($data['id_lowongan']);

        include "views/lamaran/detail.php";
    }
}
