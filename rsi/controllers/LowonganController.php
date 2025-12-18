<?php
require_once "models/Lowongan.php";

class LowonganController {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // DETAIL LOWONGAN
public function detail() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php?page=login");
        exit;
    }

    $company_id = $_SESSION['user_id'];
    
    // Ambil data lowongan beserta nama perusahaan dari users
    $stmt = $this->conn->prepare("
        SELECT l.*, u.nama AS nama_perusahaan, u.photo AS logo
        FROM lowongan l
        JOIN users u ON l.id_perusahaan = u.id
        WHERE l.id = ?
    ");
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    // Ambil data perusahaan untuk foto profil sidebar/header
    $stmt2 = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt2->bind_param("i", $company_id);
    $stmt2->execute();
    $company = $stmt2->get_result()->fetch_assoc();

    include "views/lowongan/detail_prs.php";
}


    // HALAMAN CARI LOWONGAN
    public function cari() {
        $lowongan = new Lowongan($this->conn);

        $keyword = $_GET['keyword'] ?? '';

        if (!empty($keyword)) {
            $data = $lowongan->search($keyword);
        } else {
            $data = $lowongan->getAll();
        }

        // variabel yang dipakai di view
        $lowongan = $data;

        include "views/lowongan/cari.php";
    }

    //Perusahaan

    public function index(){
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $company_id = $_SESSION['user_id'];

        $model = new Lowongan($this->conn);
        $lowongan = $model->getByCompany($company_id);

        // **TAMBAHKAN INI** - Ambil data perusahaan untuk foto profil
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $company_id);
        $stmt->execute();
        $company = $stmt->get_result()->fetch_assoc();

        include "views/lowongan/daftar.php";
    }

    public function daftar() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $company_id = $_SESSION['user_id'];

        $model = new Lowongan($this->conn);
        $lowongan = $model->getByCompany($company_id);

        // Ambil data perusahaan untuk foto profil
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $company_id);
        $stmt->execute();
        $company = $stmt->get_result()->fetch_assoc();

        include "views/lowongan/daftar.php";
    }

    public function store()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        try {
            $company_id = $_SESSION['user_id'];

            // Debug info
            echo "Company ID: " . $company_id . "<br>";

            // Ambil logo dari users.photo
            $stmt = $this->conn->prepare("SELECT photo FROM users WHERE id = ?");
            $stmt->bind_param("i", $company_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            $logo = $user['photo'] ?? 'assets/uploads/default-logo.jpg';
            echo "Logo: " . $logo . "<br>";

            $data = [
                'id_perusahaan' => $company_id,
                'posisi'        => $_POST['posisi'],
                'deskripsi'     => $_POST['deskripsi'],
                'kualifikasi'   => $_POST['kualifikasi'],
                'tipe'          => $_POST['tipe'],
                'gaji'          => $_POST['gaji'],
                'lokasi'        => $_POST['lokasi'],
                'kontak'        => $_POST['kontak'],
                'batas'         => $_POST['batas'],
                'logo'          => $logo
            ];

            echo "Data to insert: ";
            print_r($data);
            echo "<br>";

            $model = new Lowongan($this->conn);
            $result = $model->insertLowongan($data);

            if ($result) {
                header("Location: index.php?page=daftar-lowongan");
            } else {
                echo "Insert failed";
            }

        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }


    public function edit() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php?page=login");
        exit;
    }

    $lowongan_id = $_GET['id'];
    $company_id = $_SESSION['user_id'];

    // Ambil data lowongan beserta nama & logo perusahaan
    $stmt = $this->conn->prepare("
        SELECT l.*, u.nama AS nama_perusahaan, u.photo AS logo
        FROM lowongan l
        JOIN users u ON l.id_perusahaan = u.id
        WHERE l.id = ?
    ");
    $stmt->bind_param("i", $lowongan_id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if (!$data) {
        echo "Lowongan tidak ditemukan.";
        exit;
    }

    // Ambil data perusahaan untuk foto profil sidebar/header
    $stmt2 = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt2->bind_param("i", $company_id);
    $stmt2->execute();
    $company = $stmt2->get_result()->fetch_assoc();

    include "views/lowongan/edit.php";
}


    public function delete() {
        $model = new Lowongan($this->conn);
        $model->deleteLowongan($_GET['id']);
        header("Location: index.php?page=daftar-lowongan");
    }

    public function update() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php?page=login");
        exit;
    }

    $company_id = $_SESSION['user_id'];

    $lowongan_id = $_POST['id'];
    $logo_lama   = $_POST['logo_lama'];

    // Cek apakah ada file logo baru di-upload
    if (isset($_FILES['logo']) && $_FILES['logo']['name'] != '') {
        $target_dir = "assets/uploads/";
        $target_file = $target_dir . basename($_FILES['logo']['name']);
        if(move_uploaded_file($_FILES['logo']['tmp_name'], $target_file)) {
            $logo = $target_file;
        } else {
            $logo = $logo_lama; // gagal upload tetap pakai logo lama
        }
    } else {
        $logo = $logo_lama; // tidak ada file baru, tetap pakai logo lama
    }

    // Ambil data dari form
    $data = [
        'id'          => $lowongan_id,
        'posisi'      => $_POST['posisi'],
        'deskripsi'   => $_POST['deskripsi'],
        'kualifikasi' => $_POST['kualifikasi'],
        'tipe'        => $_POST['tipe'],
        'gaji'        => $_POST['gaji'],
        'lokasi'      => $_POST['lokasi'],
        'kontak'      => $_POST['kontak'],
        'batas'       => $_POST['batas'],
        'logo'        => $logo
    ];

    // Update ke database
    $model = new Lowongan($this->conn);
    $model->updateLowongan($data);

    // Redirect ke detail lowongan
    header("Location: index.php?page=detail-lowongan-prs&id=" . $lowongan_id);
}




}
