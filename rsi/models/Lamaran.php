<?php
require_once "config/database.php";

class Lamaran {
    private $conn;

     public function __construct($db = null) {
        $this->conn = $db ?? (new Database())->connect();
    }

    public function insertLamaran($data) {

        if (!isset($_SESSION)) session_start();

        $id_user = $_SESSION['user_id'];
        $id_low = $data['id_lowongan'];
        $nama = $data['nama'];
        $ttl = $data['ttl'];
        $jk = $data['jk'];
        $alamat = $data['alamat'];
        $cv = $data['cv'];
        $dok = $data['dok'];
        $status = $data['status'] ?? 'diproses';

        $sql = "INSERT INTO lamaran 
                (id_user, id_lowongan, nama, ttl, jenis_kelamin, alamat, cv, dokumen, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "iisssssss",
            $id_user, $id_low, $nama, $ttl, $jk, $alamat, $cv, $dok, $status
        );

        return $stmt->execute();
    }

    public function getById($id) {

        $sql = "SELECT lamaran.*, lowongan.perusahaan, lowongan.posisi
                FROM lamaran
                JOIN lowongan ON lamaran.id_lowongan = lowongan.id
                WHERE lamaran.id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function updateLamaran($data) {
        $sql = "UPDATE lamaran SET 
                nama = ?, ttl = ?, jenis_kelamin = ?, alamat = ?, cv = ?, dokumen = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssssi",
            $data['nama'],
            $data['ttl'],
            $data['jk'],
            $data['alamat'],
            $data['cv'],
            $data['dok'],
            $data['id']
        );

        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM lamaran WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    public function getByStatus($status) {

        $sql = "SELECT lamaran.*, lowongan.posisi, lowongan.perusahaan
                FROM lamaran
                JOIN lowongan ON lamaran.id_lowongan = lowongan.id
                WHERE lamaran.status = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $status);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function updateStatus($id, $status) {

        $sql = "UPDATE lamaran SET status = ? WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $status, $id);

        return $stmt->execute();
    }

    
    public function getRiwayatByUser($userId)
    {
        if (empty($userId)) return [];

        $sql = "SELECT lamaran.*, lowongan.posisi, lowongan.perusahaan
                FROM lamaran
                JOIN lowongan ON lamaran.id_lowongan = lowongan.id
                WHERE lamaran.id_user = ?
                AND lamaran.status IN ('diterima', 'ditolak')
                ORDER BY lamaran.id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getDiprosesByUser($userId)
    {
        $sql = "SELECT lamaran.*, lowongan.posisi, lowongan.perusahaan, lowongan.logo
                FROM lamaran
                JOIN lowongan ON lamaran.id_lowongan = lowongan.id
                WHERE lamaran.id_user = ?
                AND lamaran.status = 'diproses'
                ORDER BY lamaran.id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        return $stmt->get_result();
    }

    // Perusahaan

    public function getPelamarByCompany($company_id)
    {
        $conn = $this->conn;

        $query = "
            SELECT 
                lamaran.id AS id_lamaran,
                lamaran.*,
                u.nama AS nama_pelamar,
                u.photo,
                lw.posisi,
                p.nama AS nama_perusahaan
            FROM lamaran
            JOIN lowongan lw ON lamaran.id_lowongan = lw.id
            JOIN users u ON lamaran.id_user = u.id       -- pelamar
            JOIN users p ON lw.id_perusahaan = p.id     -- perusahaan
            WHERE lw.id_perusahaan = ?
        ";


        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $company_id);
        $stmt->execute();
        return $stmt->get_result();
    }




}
