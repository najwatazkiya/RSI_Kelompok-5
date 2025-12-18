<?php

require_once "models/Pelamar.php";

class PelamarController {
    private $model;
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->model = new Pelamar($conn);
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $id_perusahaan = $_SESSION['user_id'];
        
        // **TAMBAHKAN INI - Ambil data perusahaan untuk foto profil**
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id_perusahaan);
        $stmt->execute();
        $company = $stmt->get_result()->fetch_assoc();
        
        // Ambil data pelamar
        $pelamar_menunggu = $this->model->getPelamarByStatus($id_perusahaan, 'diproses');
        $pelamar_selesai = $this->model->getPelamarProcessed($id_perusahaan);
        
        include "views/pelamar/data.php";
    }

    public function detail($id) {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $id_perusahaan = $_SESSION['user_id'];
        
        // **TAMBAHKAN INI - Ambil data perusahaan untuk foto profil**
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id_perusahaan);
        $stmt->execute();
        $company = $stmt->get_result()->fetch_assoc();
        
        // Ambil detail pelamar
        $pelamar = $this->model->getPelamarById($id);
        
        require "views/pelamar/detail.php";
    }

    public function updateStatus($id, $status) {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $this->model->setStatus($id, $status);
        header("Location: index.php?page=company-pelamar");
        exit;
    }
}