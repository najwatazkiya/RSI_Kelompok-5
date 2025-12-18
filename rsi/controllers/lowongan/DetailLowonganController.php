<?php
require_once "models/Lowongan.php";

class DetailLowonganController {

    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }

    public function index() {
        $model = new Lowongan($this->conn);
        $data = $model->getById($_GET['id']);

        include "views/lowongan/detail.php";
    }
}
