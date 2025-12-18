<?php
require_once "models/Lamaran.php";
require_once "models/Lowongan.php";
require_once "config/database.php";

class LamaranController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function formTambah() {
        $db = new Database();
        $conn = $db->connect();
        
        $low = (new Lowongan($conn))->getById($_GET['id']);
        include "views/lamaran/tambah.php";
    }

    public function store() {

    $id_user = $_SESSION['user_id'];

    if (!isset($_SESSION)) session_start();

    // Upload CV
    $cv = "uploads/" . basename($_FILES['cv']['name']);
    move_uploaded_file($_FILES['cv']['tmp_name'], $cv);

    // Upload Dokumen
    $dok = "uploads/" . basename($_FILES['dokumen']['name']);
    move_uploaded_file($_FILES['dokumen']['tmp_name'], $dok);

    $model = new Lamaran();
    $model->insertLamaran([
        'id_lowongan' => $_POST['id_lowongan'],
        'id_user'     => $_SESSION['user_id'],   // ← WAJIB
        'nama'        => $_POST['nama'],
        'ttl'         => $_POST['ttl'],
        'jk'          => $_POST['jk'],
        'alamat'      => $_POST['alamat'],
        'cv'          => $cv,
        'dok'         => $dok,
        'status'      => 'diproses'              // ← WAJIB
    ]);

    header("Location: index.php");
}


    public function detail() {
        if (!isset($_SESSION)) session_start();

        $db = new Database();
        $conn = $db->connect();
        
        $id = $_GET['id'];

        $lamaranModel = new Lamaran();
        $data = $lamaranModel->getById($id);

        $lowonganModel = new Lowongan($conn);
        $low = $lowonganModel->getById($data['id_lowongan']);

        // --- ROLE CHECK ---
        if ($_SESSION['role'] == "pelamar") {
            include "views/lamaran/detail.php";  // Halaman untuk pelamar
        } else if ($_SESSION['role'] == "perusahaan") {
            include "views/pelamar/data.php"; // Halaman untuk perusahaan
        } else {
            echo "Role tidak dikenali!";
        }
    }


    public function edit() {
        $db = new Database();
        $conn = $db->connect();
        
        $id = $_GET['id'];

        $model = new Lamaran();
        $data = $model->getById($id);

        $lowModel = new Lowongan($conn);
        $low = $lowModel->getById($data['id_lowongan']);

        include "views/lamaran/edit.php";
    }

        public function update() {
        $id = $_POST['id'];

        // cek jika user upload file baru
        $cv = $_POST['cv_lama'];
        if (!empty($_FILES['cv']['name'])) {
            $cv = "uploads/" . basename($_FILES['cv']['name']);
            move_uploaded_file($_FILES['cv']['tmp_name'], $cv);
        }

        $dok = $_POST['dok_lama'];
        if (!empty($_FILES['dokumen']['name'])) {
            $dok = "uploads/" . basename($_FILES['dokumen']['name']);
            move_uploaded_file($_FILES['dokumen']['tmp_name'], $dok);
        }

        $model = new Lamaran();
        $model->updateLamaran([
            'id' => $id,
            'nama' => $_POST['nama'],
            'ttl' => $_POST['ttl'],
            'jk' => $_POST['jk'],
            'alamat' => $_POST['alamat'],
            'cv' => $cv,
            'dok' => $dok
        ]);

        header("Location: index.php?page=detail-lamaran&id=" . $id);
    }

        public function index()
    {
        $model = new Lamaran();
        $data = $model->getByStatus('diproses');
        include "views/dashboard";
    }

        public function updateStatus()
    {
        $id = $_POST['id'];
        $status = $_POST['status']; // diterima / ditolak

        $model = new Lamaran();
        $model->updateStatus($id, $status);

        header("Location: index.php?page=riwayat-lamaran");
    }


    //Perusahaan 

    public function idx(){

        $company_id = $_SESSION['user_id'];

        $model = new Lamaran($this->conn);
        $pelamar = $model->getPelamarByCompany($company_id);

        include "views/pelamar/data.php";
    }


}
