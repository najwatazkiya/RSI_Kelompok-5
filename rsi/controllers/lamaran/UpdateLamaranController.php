<?php
require_once "models/Lamaran.php";
require_once "models/Lowongan.php";

class UpdateLamaranController {

    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }

    public function edit() {
        $model = new Lamaran();
        $data = $model->getById($_GET['id']);

        $lowModel = new Lowongan($this->conn);
        $low = $lowModel->getById($data['id_lowongan']);

        include "views/lamaran/edit.php";
    }

    public function update() {

        $id = $_POST['id'];

        // cek upload baru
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
            'id'     => $id,
            'nama'   => $_POST['nama'],
            'ttl'    => $_POST['ttl'],
            'jk'     => $_POST['jk'],
            'alamat' => $_POST['alamat'],
            'cv'     => $cv,
            'dok'    => $dok
        ]);

        header("Location: index.php?page=detail-lamaran&id=" . $id);
    }
}
