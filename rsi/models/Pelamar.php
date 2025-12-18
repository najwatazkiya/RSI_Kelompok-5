<?php

class Pelamar 
{
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // ===========================
    // DETAIL PELAMAR
    // ===========================
    public function getPelamarById($id) {

        $stmt = $this->conn->prepare("
            SELECT 
                l.id AS id_lamaran,
                l.id_lowongan,
                l.id_user,
                l.nama,
                l.ttl,
                l.jenis_kelamin,
                l.alamat,
                l.cv,
                l.dokumen,
                l.tanggal,
                l.status,
                u.photo,
                lw.posisi
            FROM lamaran l
            JOIN users u ON l.id_user = u.id
            JOIN lowongan lw ON l.id_lowongan = lw.id
            WHERE l.id = ?
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }


    // ===========================
    // UPDATE STATUS
    // ===========================
    public function setStatus($id, $status) {
        $stmt = $this->conn->prepare("UPDATE lamaran SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }


    // ===========================
    // DATA PELAMAR MENUNGGU
    // ===========================
    public function getPelamarByStatus($id_perusahaan, $status) {
        $stmt = $this->conn->prepare("
        SELECT l.id AS id_lamaran,
            l.*, 
            l.nama,          -- ambil dari lamaran
            u.photo,         -- foto masih dari users
            lw.posisi
        FROM lamaran l
        JOIN users u ON l.id_user = u.id
        JOIN lowongan lw ON l.id_lowongan = lw.id
        WHERE lw.id_perusahaan = ? 
        AND l.status = ?
        ORDER BY l.id DESC

        ");

        $stmt->bind_param("is", $id_perusahaan, $status);
        $stmt->execute();
        return $stmt->get_result();
    }



    // ===========================
    // DATA PELAMAR (DITERIMA / DITOLAK)
    // ===========================
    public function getPelamarProcessed($id_perusahaan) {
    $stmt = $this->conn->prepare("
        SELECT l.id AS id_lamaran,
       l.*, 
       l.nama,         -- nama dari lamaran
       u.photo, 
       lw.posisi
        FROM lamaran l
        JOIN users u ON l.id_user = u.id
        JOIN lowongan lw ON l.id_lowongan = lw.id
        WHERE lw.id_perusahaan = ? 
        AND (l.status = 'diterima' OR l.status = 'ditolak')
        ORDER BY l.id DESC

    ");

    $stmt->bind_param("i", $id_perusahaan);
    $stmt->execute();
    return $stmt->get_result();
}

    public function getAllPelamar($id_perusahaan) {
    $stmt = $this->conn->prepare("
        SELECT l.id AS id_lamaran,
               l.nama,
               u.photo,
               lw.posisi
        FROM lamaran l
        JOIN users u ON l.id_user = u.id
        JOIN lowongan lw ON l.id_lowongan = lw.id
        WHERE lw.id_perusahaan = ?
        ORDER BY l.id DESC
    ");
    $stmt->bind_param("i", $id_perusahaan);
    $stmt->execute();
    return $stmt->get_result();
}


}
