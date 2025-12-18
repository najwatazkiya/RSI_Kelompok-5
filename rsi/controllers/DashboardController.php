<?php
require_once "models/Lamaran.php";
require_once "models/Lowongan.php";
require_once "models/Perusahaan.php";
require_once "models/User.php";
require_once "config/database.php";

class DashboardController {

    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // ================== DASHBOARD PELAMAR ==================
    public function index() {

        // Ambil lamaran user
        $lamaranModel = new Lamaran($this->conn);
        $lamaran = $lamaranModel->getDiprosesByUser($_SESSION['user_id']);

        // Ambil semua lowongan
        $lowonganModel = new Lowongan($this->conn);
        $lowongan = $lowonganModel->getAll();

        include "views/dashboard.php";
    }

    // ================== DASHBOARD PERUSAHAAN ==================
    public function idx() {
        $low = new Lowongan($this->conn);
        $lam = new Lamaran($this->conn);
        $userModel = new User($this->conn);

        $company_id = $_SESSION['user_id'];

        // AMBIL DATA PERUSAHAAN
        $company = $userModel->getById($company_id);

        // AMBIL DATA LOWONGAN
        $dataLowongan = $low->getByCompany($company_id);
        $lowongan = [];
        while ($row = $dataLowongan->fetch_assoc()) {
            $lowongan[] = $row;
        }

        // AMBIL DATA PELAMAR
        $dataPelamar = $lam->getPelamarByCompany($company_id);
        $pelamar = [];

        while ($row = $dataPelamar->fetch_assoc()) {
            $photo = $userModel->getPhotoByUser($row['id_user']);
            $row['photo_user'] = $photo ? $photo['photo'] : "default.png";
            $pelamar[] = $row;
        }

        // CHART
        $chartQuery = $this->conn->query("
            SELECT 
                lowongan.posisi,
                COUNT(lamaran.id) AS total
            FROM lamaran
            INNER JOIN lowongan ON lowongan.id = lamaran.id_lowongan
            WHERE lowongan.id_perusahaan = $company_id
            GROUP BY lowongan.posisi
            ORDER BY total DESC
        ");

        $posisi_chart = [];
        $jumlah_chart = [];

        while ($row = $chartQuery->fetch_assoc()) {
            $posisi_chart[] = $row['posisi'];
            $jumlah_chart[] = (int)$row['total'];
        }

        include "views/dashboard_prs.php";
    }


}
