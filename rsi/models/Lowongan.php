<?php
require_once "config/database.php";

class Lowongan {
    private $conn;
    private $table = "lowongan";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM lowongan ORDER BY id DESC";
        $result = $this->conn->query($query);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function search($keyword) {
        $key = "%$keyword%";
        
        $query = "SELECT * FROM lowongan 
                  WHERE perusahaan LIKE ? 
                     OR posisi LIKE ?
                  ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $key, $key);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getPelamarByCompany($company_id)
    {
        $query = "
            SELECT 
                lamaran.id AS id_lamaran,
                lamaran.*,
                users.nama,
                users.photo,
                lowongan.posisi
            FROM lamaran
            JOIN users ON lamaran.id_user = users.id
            JOIN lowongan ON lamaran.id_lowongan = lowongan.id
            WHERE lowongan.id_perusahaan = ?
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $company_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getById($id) {
        $query = "SELECT * FROM lowongan WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }


    // Perusahaan

    public function getByCompany($company_id) {
        $stmt = $this->conn->prepare("
        SELECT l.*, u.photo AS logo
        FROM lowongan l
        JOIN users u ON l.id_perusahaan = u.id
        WHERE l.id_perusahaan = ?
    ");

        $stmt->bind_param("i", $company_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function insertLowongan($data)
    {
        $query = "INSERT INTO lowongan 
            (id_perusahaan, posisi, deskripsi, kualifikasi, tipe, gaji, lokasi, kontak, batas, logo) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "isssssssss",
            $data['id_perusahaan'],
            $data['posisi'],
            $data['deskripsi'],
            $data['kualifikasi'],
            $data['tipe'],
            $data['gaji'],
            $data['lokasi'],
            $data['kontak'],
            $data['batas'],
            $data['logo']
        );

        return $stmt->execute();
    }

    public function updateLowongan($data)
    {
        $query = "UPDATE lowongan SET 
                    posisi = ?, 
                    deskripsi = ?, 
                    kualifikasi = ?, 
                    tipe = ?,
                    gaji = ?, 
                    lokasi = ?, 
                    kontak = ?, 
                    batas = ?, 
                    logo = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "sssssssssi",
            $data['posisi'],
            $data['deskripsi'],
            $data['kualifikasi'],
            $data['tipe'],
            $data['gaji'],
            $data['lokasi'],
            $data['kontak'],
            $data['batas'],
            $data['logo'],
            $data['id']
        );

        return $stmt->execute();
    }

    public function deleteLowongan($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM lowongan WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }



    
}
