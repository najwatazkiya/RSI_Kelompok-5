<?php
require_once "models/Lamaran.php";
require_once "models/Lowongan.php";

class TambahLamaranController {

    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }

    public function form() {
        $low = (new Lowongan($this->conn))->getById($_GET['id']);
        include "views/lamaran/tambah.php";
    }

    public function store() {
        session_start();

        // Upload CV
        $cv = "uploads/" . basename($_FILES['cv']['name']);
        move_uploaded_file($_FILES['cv']['tmp_name'], $cv);

        // Upload Dokumen
        $dok = "uploads/" . basename($_FILES['dokumen']['name']);
        move_uploaded_file($_FILES['dokumen']['tmp_name'], $dok);

        $model = new Lamaran();
        $model->insertLamaran([
            'id_lowongan' => $_POST['id_lowongan'],
            'id_user'     => $_SESSION['user_id'],
            'nama'        => $_POST['nama'],
            'ttl'         => $_POST['ttl'],
            'jk'          => $_POST['jk'],
            'alamat'      => $_POST['alamat'],
            'cv'          => $cv,
            'dok'         => $dok,
            'status'      => 'diproses'
        ]);

        header("Location: index.php");
    }
}
