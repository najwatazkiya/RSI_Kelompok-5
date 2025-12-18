<?php
require_once "models/Lamaran.php";

class HapusLamaranController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function index() {
        if (!isset($_GET['id'])) {
            header("Location: index.php?page=riwayat-lamaran");
            exit;
        }

        $id = intval($_GET['id']);
        $lamaran = new Lamaran($this->conn);
        $lamaran->delete($id);

        header("Location: index.php?page=riwayat-lamaran");
    }
}
