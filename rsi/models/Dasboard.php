<?php

class Dashboard {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Ambil daftar lowongan milik perusahaan
    public function getLowonganByPerusahaan($id_perusahaan) {
        $query = $this->db->query("
            SELECT id, posisi, perusahaan, tipe, lokasi, logo
            FROM lowongan
            WHERE id_perusahaan = $id_perusahaan
            ORDER BY id DESC
        ");

        return $query->fetch_all(MYSQLI_ASSOC);
    }

    // Ambil data pelamar dari tabel users
    public function getPelamarByPerusahaan($id_perusahaan) {
        $query = $this->db->query("
            SELECT 
                lamaran.id AS id_lamaran,
                users.nama,
                users.photo,
                lowongan.posisi
            FROM lamaran
            INNER JOIN users ON users.id = lamaran.id_user
            INNER JOIN lowongan ON lowongan.id = lamaran.id_lowongan
            WHERE lowongan.id_perusahaan = $id_perusahaan
            ORDER BY lamaran.id DESC
        ");

        return $query->fetch_all(MYSQLI_ASSOC);
    }

    // Data untuk chart pelamar berdasarkan posisi
    public function getChartPelamar($id_perusahaan) {

        $query = $this->db->query("
            SELECT 
                lowongan.posisi,
                COUNT(lamaran.id) AS total
            FROM lamaran
            INNER JOIN lowongan ON lowongan.id = lamaran.id_lowongan
            WHERE lowongan.id_perusahaan = $id_perusahaan
            GROUP BY lowongan.posisi
            ORDER BY total DESC
        ");

        $posisi = [];
        $jumlah = [];

        while ($row = $query->fetch_assoc()) {
            $posisi[] = $row['posisi'];
            $jumlah[] = (int)$row['total'];
        }

        return [$posisi, $jumlah];
    }
}
